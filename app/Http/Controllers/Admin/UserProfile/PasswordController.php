<?php

namespace App\Http\Controllers\Admin\UserProfile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class PasswordController extends Controller
{
    public function show()
    {
        return Inertia::render('Admin/Profile/Password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.user.password')
            ->with('alertState', 'success')
            ->with('alertMessage', 'Password berhasil diperbarui.');
    }
}
