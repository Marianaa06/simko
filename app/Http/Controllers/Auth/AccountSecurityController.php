<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Concerns\InteractsWithRoleLayout;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountSecurityController extends Controller
{
    use InteractsWithRoleLayout;

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('security.index', [
            'layout' => $this->layoutFor($user),
            'organization' => $this->activeOrganizationForLayout($user),
            'user' => $user,
            'otpExpiresMinutes' => max(1, (int) config('security.otp_expires_minutes', 5)),
            'otpMaxAttempts' => max(1, (int) config('security.otp_max_attempts', 5)),
        ]);
    }
}
