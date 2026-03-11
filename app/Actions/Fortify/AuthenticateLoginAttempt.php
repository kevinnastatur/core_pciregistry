<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthenticateLoginAttempt
{
    public function __invoke(Request $request): ?User
    {
        $user = User::where(function (Builder $query) use ($request) {
            $query->where('email', $request->email)
                  ->orWhere('username', $request->email);
        })
        ->where('status', true)
        ->whereHas('role', function (Builder $query) {
            $query->whereIn('tipe_user', ['Backend User']);
        })
        ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            return $user;
        }

        return null;
    }
}
