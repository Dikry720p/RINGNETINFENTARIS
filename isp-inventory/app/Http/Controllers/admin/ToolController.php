<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ToolRequest;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status');

        $tools = Tool::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when($status, fn($q) => $q->where('availability_status', $status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tools.index', compact('tools', 'search', 'status'));
    }

    public function create(): View
    {
        $categories = Category::query()->active()->forTools()->orderBy('name')->get();
        $tool = new Tool([
            'available_qty' => 1,
            'borrowed_qty' => 0,
            'damaged_qty' => 0,
            'maintenance_qty' => 0,
            'condition' => 'baik',
            'availability_status' => 'tersedia',
            'is_active' => true,
        ]);

        return view('admin.tools.form', compact('tool', 'categories'));
    }

    public function store(ToolRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['total_qty'] = $data['available_qty'] + $data['borrowed_qty'] + $data['damaged_qty'] + $data['maintenance_qty'];

        Tool::query()->create($data);

        return redirect()->route('admin.tools.index')
            ->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function edit(Tool $tool): View
    {
        $categories = Category::query()->active()->forTools()->orderBy('name')->get();

        return view('admin.tools.form', compact('tool', 'categories'));
    }

    public function update(ToolRequest $request, Tool $tool): RedirectResponse
    {
        $data = $request->validated();
        $data['total_qty'] = $data['available_qty'] + $data['borrowed_qty'] + $data['damaged_qty'] + $data['maintenance_qty'];

        $tool->update($data);

        return redirect()->route('admin.tools.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    public function toggleActive(Tool $tool): RedirectResponse
    {
        $tool->update(['is_active' => ! $tool->is_active]);

        return back()->with('success', 'Status aktif alat berhasil diubah.');
    }

    public function destroy(Tool $tool): RedirectResponse
    {
        if ($tool->borrowed_qty > 0) {
            return back()->withErrors(['tool' => 'Alat masih memiliki unit yang dipinjam dan tidak dapat diarsipkan.']);
        }

        $tool->update(['is_active' => false]);
        $tool->delete();

        return redirect()->route('admin.tools.index')
            ->with('success', 'Alat diarsipkan (soft delete); riwayat peminjaman tetap tersimpan.');
    }
}
