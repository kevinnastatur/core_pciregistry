<?php

namespace App\Http\Controllers\Admin\UserProfile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return Inertia::render('Admin/Profile/Show', [
            'user' => $request->user()->load('role'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'alamat_lengkap' => 'nullable|string',
        ]);

        $user->update($request->only(['nama_lengkap', 'nomor_hp', 'alamat_lengkap']));

        return redirect()->route('admin.user.profile')
            ->with('alertState', 'success')
            ->with('alertMessage', 'Profil berhasil diperbarui.');
    }
}
