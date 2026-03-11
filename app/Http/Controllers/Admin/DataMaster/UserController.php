<?php

namespace App\Http\Controllers\Admin\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/DataMaster/User/Index');
    }

    public function table(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 10));

        return response_json(true, null, 'Success', $users);
    }

    public function create()
    {
        $roles = Role::select('id', 'nama_jabatan', 'tipe_user')->orderBy('nama_jabatan')->get();

        return Inertia::render('Admin/DataMaster/User/Create', [
            'roles' => $roles,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nomor_hp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'alamat_lengkap' => 'nullable|string',
            'id_jabatan' => 'required|exists:roles,id',
            'status' => 'required|boolean',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nomor_hp' => $request->nomor_hp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_lengkap' => $request->alamat_lengkap,
            'id_jabatan' => $request->id_jabatan,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.data-master.user.index')
            ->with('alertState', 'success')
            ->with('alertMessage', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = Role::select('id', 'nama_jabatan', 'tipe_user')->orderBy('nama_jabatan')->get();

        return Inertia::render('Admin/DataMaster/User/Edit', [
            'user' => $user->load('role'),
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'nomor_hp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'alamat_lengkap' => 'nullable|string',
            'id_jabatan' => 'required|exists:roles,id',
            'status' => 'required|boolean',
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_lengkap' => $request->alamat_lengkap,
            'id_jabatan' => $request->id_jabatan,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.data-master.user.index')
            ->with('alertState', 'success')
            ->with('alertMessage', 'User berhasil diubah.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.data-master.user.index')
            ->with('alertState', 'success')
            ->with('alertMessage', 'User berhasil dihapus.');
    }
}
