<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthSecurityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, AuthSecurityService $security): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $security->recordSuccessfulLogin($request->user(), $request);

        return redirect()->intended(route('dashboard', absolute: false))
            ->with('auth_flash', [
                'type' => 'success',
                'title' => 'Bem-vindo de volta!',
                'text' => 'Login realizado com sucesso.',
            ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('auth_flash', [
                'type' => 'success',
                'title' => 'Até logo!',
                'text' => 'Você saiu da sua conta.',
            ]);
    }
}
