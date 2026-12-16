<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductCategoryRequest;
use App\Http\Requests\UpdateProductCategoryRequest;
use App\Models\Principal;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\System\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminProductCategoryController extends Controller
{
    public function index(Request $request)
    {
        $principalFilter = $request->query('principal_id');

        $parents = ProductCategory::query()
            ->whereNull('parent_id')
            ->when($principalFilter !== null && $principalFilter !== '', function ($q) use ($principalFilter) {
                if ($principalFilter === 'unassigned') {
                    $q->whereNull('principal_id');
                } else {
                    $q->where('principal_id', (int) $principalFilter);
                }
            })
            ->select(['id', 'principal_id', 'key', 'name', 'parent_id', 'sort_order'])
            ->with([
                'principal:id,name',
                'children' => fn ($q) => $q
                    ->select(['id', 'principal_id', 'key', 'name', 'parent_id', 'sort_order'])
                    ->orderBy('sort_order')
                    ->orderBy('name'),
            ])
            ->withCount('children')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $principals = Principal::orderBy('name')->get(['id', 'name']);

        return view('admin.categories.index', compact('parents', 'principals', 'principalFilter'));
    }

    public function create(Request $request)
    {
        $principals = Principal::orderBy('name')->get(['id', 'name']);
        $parents = ProductCategory::with('principal:id,name')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'principal_id', 'key', 'name']);

        $selectedParentId = $request->query('parent_id');
        $selectedPrincipalId = $request->query('principal_id');

        if ($selectedParentId && ! $selectedPrincipalId) {
            $parentObj = ProductCategory::find($selectedParentId);
            $selectedPrincipalId = $parentObj?->principal_id;
        }

        return view('admin.categories.form', [
            'category' => null,
            'principals' => $principals,
            'parents' => $parents,
            'selectedParentId' => $selectedParentId,
            'selectedPrincipalId' => $selectedPrincipalId,
        ]);
    }

    public function store(StoreProductCategoryRequest $request)
    {
        $key = $request->input('key')
            ? Str::slug($request->input('key'))
            : Str::slug($request->input('name'));

        if (ProductCategory::where('key', $key)->exists()) {
            $key = $key.'-'.Str::random(4);
        }

        $parentId = $request->input('parent_id') ?: null;
        $principalId = $request->input('principal_id') ?: null;

        if ($parentId) {
            $parent = ProductCategory::find($parentId);
            if ($parent && $parent->principal_id) {
                $principalId = $parent->principal_id;
            }
        }

        $cat = ProductCategory::create([
            'principal_id' => $principalId,
            'key' => $key,
            'name' => trim($request->input('name')),
            'parent_id' => $parentId,
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);

        AuditLogger::log('product_category.create', 'ProductCategory', $cat->id, [
            'principal_id' => $cat->principal_id,
            'key' => $cat->key,
            'name' => $cat->name,
            'parent_id' => $cat->parent_id,
        ]);

        Cache::forget('categories_structure');

        $label = $cat->parent_id ? 'Sub-kategori' : 'Kategori';

        return redirect()->route('admin.categories.index')
            ->with('success', "{$label} \"{$cat->name}\" berhasil ditambahkan!");
    }

    public function edit(int $id)
    {
        $category = ProductCategory::findOrFail($id);
        $principals = Principal::orderBy('name')->get(['id', 'name']);
        $parents = ProductCategory::with('principal:id,name')
            ->whereNull('parent_id')
            ->where('id', '!=', $id)
            ->orderBy('sort_order')->orderBy('name')
            ->get(['id', 'principal_id', 'key', 'name']);

        return view('admin.categories.form', [
            'category' => $category,
            'principals' => $principals,
            'parents' => $parents,
            'selectedParentId' => $category->parent_id,
            'selectedPrincipalId' => $category->principal_id,
        ]);
    }

    public function update(UpdateProductCategoryRequest $request, int $id)
    {
        $category = ProductCategory::findOrFail($id);

        $newParentId = $request->input('parent_id') ?: null;
        $principalId = $request->input('principal_id') ?: null;

        if ($newParentId && $category->children()->exists()) {
            return back()->withInput()->withErrors(['parent_id' => 'Kategori yang memiliki subkategori tidak dapat dijadikan subkategori. Pindahkan subkategorinya terlebih dahulu.']);
        }

        if ($newParentId) {
            $parent = ProductCategory::find($newParentId);
            if ($parent && $parent->principal_id) {
                $principalId = $parent->principal_id;
            }
        }

        $key = $request->input('key')
            ? Str::slug($request->input('key'))
            : $category->key;

        $old = $category->toArray();
        $oldKey = $old['key'];

        DB::transaction(function () use ($category, $key, $oldKey, $request, $newParentId, $principalId) {
            $category->update([
                'principal_id' => $principalId,
                'key' => $key,
                'name' => trim($request->input('name')),
                'parent_id' => $newParentId,
                'sort_order' => (int) $request->input('sort_order', 0),
            ]);

            // Sinkronkan principal_id ke seluruh sub-kategori jika ini adalah kategori induk
            if (is_null($newParentId)) {
                $category->children()->update(['principal_id' => $principalId]);
            }

            if ($oldKey !== $key) {
                Product::where('category', $oldKey)->update(['category' => $key]);
                Product::where('sub_category', $oldKey)->update(['sub_category' => $key]);
            }
        });

        AuditLogger::log('product_category.update', 'ProductCategory', $id, [
            'old_name' => $old['name'],
            'new_name' => $category->name,
            'old_key' => $old['key'],
            'new_key' => $category->key,
            'principal_id' => $principalId,
        ]);

        Cache::forget('categories_structure');

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui!");
    }

    public function destroy(int $id)
    {
        $category = ProductCategory::with('children')->withCount('children')->findOrFail($id);

        $allKeys = collect([$category->key])
            ->merge($category->children->pluck('key'))
            ->unique()
            ->all();

        $usedByProducts = DB::table('products')
            ->where(function ($q) use ($allKeys) {
                $q->whereIn('category', $allKeys)
                    ->orWhereIn('sub_category', $allKeys);
            })
            ->exists();

        if ($usedByProducts) {
            return back()->with('error', "Kategori \"{$category->name}\" atau subkategorinya tidak bisa dihapus karena masih digunakan oleh produk. Pindahkan produk terkait terlebih dahulu.");
        }

        $name = $category->name;

        DB::transaction(function () use ($category) {
            foreach ($category->children as $child) {
                $child->delete();
            }

            $category->delete();
        });

        AuditLogger::log('product_category.delete', 'ProductCategory', $id, ['name' => $name]);
        Cache::forget('categories_structure');

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }

    /**
     * API endpoint:
     * - GET /admin/api/subcategories?parent_id=X  -> sub-kategori milik kategori X
     * - GET /admin/api/subcategories?principal_id=Y -> kategori utama milik prinsipal Y
     */
    public function apiSubcategories(Request $request)
    {
        if ($request->has('principal_id')) {
            $principalId = $request->query('principal_id');
            $query = ProductCategory::whereNull('parent_id')
                ->orderBy('sort_order')
                ->orderBy('name');

            if ($principalId !== null && $principalId !== '') {
                if (! ctype_digit((string) $principalId)) {
                    return response()->json([]);
                }
                $query->where(function ($q) use ($principalId) {
                    $q->where('principal_id', (int) $principalId)
                        ->orWhereNull('principal_id');
                });
            }

            return response()->json($query->get(['id', 'principal_id', 'key', 'name']));
        }

        $parentId = $request->query('parent_id');
        if (! $parentId) {
            return response()->json([]);
        }

        $subs = ProductCategory::where('parent_id', $parentId)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'principal_id', 'key', 'name']);

        return response()->json($subs);
    }
}
