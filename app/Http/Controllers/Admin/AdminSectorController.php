<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSectorRequest;
use App\Http\Requests\UpdateSectorRequest;
use App\Services\AuditLogger;
use App\Services\ProductService;
use App\Services\SectorService;
use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSectorController extends Controller
{
    use HandlesImageUploads;

    protected SectorService $sectors;

    public function __construct(SectorService $sectors)
    {
        $this->sectors = $sectors;
    }

    public function index()
    {
        $sectors = $this->sectors->getSectors();
        $productCounts = DB::table('product_sector')
            ->select('sector_id', DB::raw('count(*) as count'))
            ->groupBy('sector_id')
            ->pluck('count', 'sector_id')
            ->all();

        return view('admin.sectors.index', compact('sectors', 'productCounts'));
    }

    public function create()
    {
        return view('admin.sectors.form');
    }

    public function store(StoreSectorRequest $request)
    {
        $id = strtolower($request->input('id'));

        if ($this->sectors->getSectorById($id)) {
            return redirect()->back()->withInput()->with('error', 'Sektor dengan ID tersebut sudah ada.');
        }

        $descRaw = $request->input('description', '');
        $description = array_filter(array_map('trim', explode("\n", $descRaw)));

        $image = $this->handleImageUpload($request, 'image_file', 'image_url', '');

        $sector = [
            'id' => $id,
            'name' => $request->input('name'),
            'description' => $description,
            'image' => $image,
        ];

        $this->sectors->addSector($sector);
        if ($secModel = \App\Models\Sector::find($id)) { $enIn = $request->input('translations.en', []); if (isset($enIn['description'])) { $enIn['description'] = array_values(array_filter(array_map('trim', explode("\n", (string) $enIn['description'])))); } $this->syncEnTranslations($secModel, $enIn); }

        AuditLogger::log('sector.create', 'Sector', $id, [
            'name' => $sector['name'],
            'id' => $id,
        ]);

        app(ProductService::class)->clearProductsCache();

        return redirect()->route('admin.sectors')->with('success', 'Sektor industri baru berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $sector = $this->sectors->getSectorById($id);
        if (! $sector) {
            return redirect()->route('admin.sectors')->with('error', 'Sektor tidak ditemukan.');
        }

        return view('admin.sectors.form', compact('sector'));
    }

    public function update(UpdateSectorRequest $request, string $id)
    {
        $sector = $this->sectors->getSectorById($id);
        if (! $sector) {
            return redirect()->route('admin.sectors')->with('error', 'Sektor tidak ditemukan.');
        }

        $oldName = $sector['name'] ?? null;
        $descRaw = $request->input('description', '');
        $description = array_filter(array_map('trim', explode("\n", $descRaw)));

        $existingImg = $sector['image'] ?? '';
        $image = $this->handleImageUpload($request, 'image_file', 'image_url', $existingImg);

        $updatedSector = [
            'id' => $id,
            'name' => $request->input('name'),
            'description' => $description,
            'image' => $image,
        ];

        $this->sectors->updateSector($id, $updatedSector);
        if ($secModel = \App\Models\Sector::find($id)) { $enIn = $request->input('translations.en', []); if (isset($enIn['description'])) { $enIn['description'] = array_values(array_filter(array_map('trim', explode("\n", (string) $enIn['description'])))); } $this->syncEnTranslations($secModel, $enIn); }

        AuditLogger::log('sector.update', 'Sector', $id, [
            'old_name' => $oldName,
            'new_name' => $updatedSector['name'],
            'id' => $id,
        ]);

        app(ProductService::class)->clearProductsCache();

        return redirect()->route('admin.sectors')->with('success', 'Sektor berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $sector = $this->sectors->getSectorById($id);
        if (! $sector) {
            return redirect()->route('admin.sectors')->with('error', 'Sektor tidak ditemukan.');
        }

        $usedCount = DB::table('product_sector')->where('sector_id', $id)->count();
        if ($usedCount > 0) {
            return redirect()->route('admin.sectors')->with('error', "Sektor \"{$sector['name']}\" masih terhubung dengan {$usedCount} produk katalog. Silakan hapus atau ubah pemetaan sektor pada produk terkait terlebih dahulu.");
        }

        $name = $sector['name'] ?? null;
        $this->sectors->deleteSector($id);

        AuditLogger::log('sector.delete', 'Sector', $id, [
            'name' => $name,
            'id' => $id,
        ]);

        app(ProductService::class)->clearProductsCache();

        return redirect()->route('admin.sectors')->with('success', 'Sektor berhasil dihapus!');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'string',
        ]);

        $ids = $validated['ids'];

        $usedSectorIds = DB::table('product_sector')->whereIn('sector_id', $ids)->pluck('sector_id')->unique();
        if ($usedSectorIds->isNotEmpty()) {
            $usedNames = $usedSectorIds->map(fn ($sid) => $this->sectors->getSectorById($sid)['name'] ?? $sid)->implode(', ');

            return redirect()->route('admin.sectors')
                ->with('error', "Sektor berikut masih terhubung dengan produk katalog: {$usedNames}. Silakan ubah produk terkait terlebih dahulu.");
        }

        $count = 0;
        foreach ($ids as $id) {
            if ($this->sectors->deleteSector($id)) {
                $count++;
            }
        }

        AuditLogger::log('sector.bulk_delete', 'Sector', null, [
            'count' => $count,
            'ids' => $ids,
        ]);

        app(ProductService::class)->clearProductsCache();

        return redirect()->route('admin.sectors')->with('success', "{$count} sektor berhasil dihapus!");
    }

    private function syncEnTranslations(\Illuminate\Database\Eloquent\Model $model, array $fields): void
    {
        $clean = [];
        foreach ($fields as $k => $v) {
            if (is_array($v)) {
                $arr = array_values(array_filter(array_map('trim', $v), fn($item) => $item !== ''));
                if (!empty($arr)) {
                    $clean[$k] = $arr;
                }
            } else {
                $val = trim((string) ($v ?? ''));
                if ($val !== '' && $val !== '<p><br></p>') {
                    $clean[$k] = $val;
                }
            }
        }
        $existing = is_array($model->translations) ? $model->translations : [];
        if (empty($clean)) {
            unset($existing['en']);
        } else {
            $existing['en'] = $clean;
        }
        $model->translations = empty($existing) ? null : $existing;
        $model->saveQuietly();
    }
}
