<?php
namespace App\Http\Controllers\Employeur\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employeur;
use App\Notifications\EmployeurResetPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showForgotForm(): View
    {
        return view('employeur.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::broker('employeurs')->sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request): View
    {
        return view('employeur.auth.reset-password', ['request' => $request]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::broker('employeurs')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Employeur $employeur) use ($request) {
                $employeur->forceFill([
                    'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                ])->save();

                event(new \Illuminate\Auth\Events\PasswordReset($employeur));
            }
        );

        return $status == Password::PASSWORD_RESET
            ? redirect()->route('employeur.login')->with('status', __($status))
            : back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
    }
}