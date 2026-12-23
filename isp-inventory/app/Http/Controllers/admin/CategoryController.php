<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->input('type');

        $categories = Category::query()
            ->withCount(['tools', 'materials'])
            ->when(in_array($type, ['tool', 'material', 'both'], true), fn($q) => $q->where('type', $type))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'type'));
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['type' => 'both', 'is_active' => true])]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori inventaris berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori inventaris berhasil diperbarui.');
    }

    public function toggleActive(Category $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', 'Status aktif kategori berhasil diubah.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->tools()->exists() || $category->materials()->exists()) {
            $category->update(['is_active' => false]);

            return back()->with('success', 'Kategori masih dipakai inventaris sehingga dinonaktifkan (bukan dihapus permanen).');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diarsipkan (soft delete).');
    }
}
