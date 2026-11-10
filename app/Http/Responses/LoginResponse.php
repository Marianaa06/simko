<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = auth()->user();

        if ($user && $user->isSystemAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('organizations.index');
    }
}
