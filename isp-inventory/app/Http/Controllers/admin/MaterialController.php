<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MaterialRequest;
use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $lowOnly = $request->boolean('low_stock');

        $materials = Material::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when($lowOnly, fn($q) => $q->lowStock())
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.materials.index', compact('materials', 'search', 'lowOnly'));
    }

    public function create(): View
    {
        $categories = Category::query()->active()->forMaterials()->orderBy('name')->get();
        $material = new Material([
            'unit' => 'Pcs',
            'stock_qty' => 0,
            'min_stock_qty' => 0,
            'requires_serial' => false,
            'is_active' => true,
        ]);

        return view('admin.materials.form', compact('material', 'categories'));
    }

    public function store(MaterialRequest $request): RedirectResponse
    {
        Material::query()->create($request->validated());

        return redirect()->route('admin.materials.index')
            ->with('success', 'Data bahan/material berhasil ditambahkan.');
    }

    public function edit(Material $material): View
    {
        $categories = Category::query()->active()->forMaterials()->orderBy('name')->get();

        return view('admin.materials.form', compact('material', 'categories'));
    }

    public function update(MaterialRequest $request, Material $material): RedirectResponse
    {
        $material->update($request->validated());

        return redirect()->route('admin.materials.index')
            ->with('success', 'Data bahan/material berhasil diperbarui.');
    }

    public function toggleActive(Material $material): RedirectResponse
    {
        $material->update(['is_active' => ! $material->is_active]);

        return back()->with('success', 'Status aktif bahan berhasil diubah.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $material->update(['is_active' => false]);
        $material->delete();

        return redirect()->route('admin.materials.index')
            ->with('success', 'Bahan diarsipkan (soft delete); riwayat transaksi tetap tersimpan.');
    }
}
