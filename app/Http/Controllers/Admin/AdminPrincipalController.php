<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrincipalRequest;
use App\Http\Requests\UpdatePrincipalRequest;
use App\Models\Principal;
use App\Services\Catalog\PrincipalService;
use App\Services\System\AuditLogger;
use Illuminate\Http\Request;

class AdminPrincipalController extends Controller
{
    public function __construct(protected PrincipalService $principals) {}

    public function index(Request $request)
    {
        $search = $request->input('s');

        $principals = Principal::query()
            ->withCount(['categories', 'products'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('badge', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('admin.principals.index', compact('principals', 'search'));
    }

    public function create()
    {
        return view('admin.principals.form');
    }

    public function store(StorePrincipalRequest $request)
    {
        $principal = $this->principals->createPrincipal($request);

        AuditLogger::log('principal.create', 'Principal', $principal->id, [
            'name' => $principal->name,
            'status' => $principal->status,
        ]);

        return redirect()->route('admin.principals')->with('success', 'Prinsipal / Mitra beserta kategori berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $principal = Principal::with(['categories.children'])->find($id);
        if (! $principal) {
            return redirect()->route('admin.principals')->with('error', 'Prinsipal tidak ditemukan.');
        }

        return view('admin.principals.form', compact('principal'));
    }

    public function update(UpdatePrincipalRequest $request, int $id)
    {
        $principal = Principal::find($id);
        if (! $principal) {
            return redirect()->route('admin.principals')->with('error', 'Prinsipal tidak ditemukan.');
        }

        $oldName = $principal->name;

        try {
            $principal = $this->principals->updatePrincipal($principal, $request);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        AuditLogger::log('principal.update', 'Principal', $principal->id, [
            'old_name' => $oldName,
            'new_name' => $principal->name,
            'status' => $principal->status,
        ]);

        return redirect()->route('admin.principals')->with('success', 'Prinsipal / Mitra dan struktur kategorinya berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        $principal = Principal::find($id);
        if (! $principal) {
            return redirect()->route('admin.principals')->with('error', 'Prinsipal tidak ditemukan.');
        }

        $name = $principal->name;

        try {
            $this->principals->deletePrincipal($principal);
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.principals')->with('error', $e->getMessage());
        }

        AuditLogger::log('principal.delete', 'Principal', $id, [
            'name' => $name,
        ]);

        return redirect()->route('admin.principals')->with('success', 'Prinsipal berhasil dihapus!');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:principals,id',
        ]);

        $ids = $validated['ids'];

        try {
            $count = $this->principals->bulkDeletePrincipals($ids);
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.principals')->with('error', $e->getMessage());
        }

        AuditLogger::log('principal.bulk_delete', 'Principal', null, [
            'count' => $count,
            'ids' => $ids,
        ]);

        return redirect()->route('admin.principals')->with('success', "{$count} prinsipal berhasil dihapus!");
    }
}
