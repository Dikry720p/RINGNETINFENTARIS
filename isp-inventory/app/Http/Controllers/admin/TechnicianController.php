<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TechnicianRequest;
use App\Models\Technician;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TechnicianController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status');

        $technicians = Technician::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('team_label', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.technicians.index', compact('technicians', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.technicians.form', ['technician' => new Technician(['is_active' => true])]);
    }

    public function store(TechnicianRequest $request): RedirectResponse
    {
        Technician::query()->create($request->validated());

        return redirect()->route('admin.technicians.index')
            ->with('success', 'Data teknisi berhasil ditambahkan.');
    }

    public function edit(Technician $technician): View
    {
        return view('admin.technicians.form', compact('technician'));
    }

    public function update(TechnicianRequest $request, Technician $technician): RedirectResponse
    {
        $technician->update($request->validated());

        return redirect()->route('admin.technicians.index')
            ->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function toggleActive(Technician $technician): RedirectResponse
    {
        $technician->update(['is_active' => ! $technician->is_active]);

        return back()->with('success', 'Status aktif teknisi berhasil diubah.');
    }

    public function destroy(Technician $technician): RedirectResponse
    {
        $technician->update(['is_active' => false]);
        $technician->delete();

        return redirect()->route('admin.technicians.index')
            ->with('success', 'Teknisi diarsipkan (soft delete); riwayat transaksi tetap tersimpan.');
    }
}
