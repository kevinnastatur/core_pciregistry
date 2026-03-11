<?php

namespace App\Http\Controllers\Admin\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class RoleController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/DataMaster/Role/Index');
    }

    public function table(Request $request)
    {
        $query = Role::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_jabatan', 'like', "%{$search}%")
                  ->orWhere('tipe_user', 'like', "%{$search}%");
            });
        }

        $roles = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 10));

        return response_json(true, null, 'Success', $roles);
    }

    public function create()
    {
        return Inertia::render('Admin/DataMaster/Role/Create', [
            'userAccess' => config('user-access.access'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'tipe_user' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'hak_akses' => 'nullable|array',
        ]);

        Role::create([
            'slug' => Str::slug($request->nama_jabatan) . '-' . uniqid(),
            'nama_jabatan' => $request->nama_jabatan,
            'tipe_user' => $request->tipe_user,
            'keterangan' => $request->keterangan,
            'hak_akses' => $request->hak_akses ?? [],
        ]);

        return redirect()->route('admin.data-master.role.index')
            ->with('alertState', 'success')
            ->with('alertMessage', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        return Inertia::render('Admin/DataMaster/Role/Edit', [
            'role' => $role,
            'userAccess' => config('user-access.access'),
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'tipe_user' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'hak_akses' => 'nullable|array',
        ]);

        $role->update([
            'nama_jabatan' => $request->nama_jabatan,
            'tipe_user' => $request->tipe_user,
            'keterangan' => $request->keterangan,
            'hak_akses' => $request->hak_akses ?? [],
        ]);

        return redirect()->route('admin.data-master.role.index')
            ->with('alertState', 'success')
            ->with('alertMessage', 'Role berhasil diubah.');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('admin.data-master.role.index')
            ->with('alertState', 'success')
            ->with('alertMessage', 'Role berhasil dihapus.');
    }
}
