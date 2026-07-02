<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Disparamos o pedido de link de redefinição. O retorno de sendResetLink()
        // é INTENCIONALMENTE ignorado na resposta ao usuário (ver comentário abaixo).
        Password::sendResetLink(
            $request->only('email')
        );

        // Proteção contra enumeração de e-mail: independentemente do e-mail existir
        // ou não no banco (Password::RESET_LINK_SENT vs. Password::INVALID_USER),
        // ou de o broker ter internamente aplicado o throttle de reenvio
        // (Password::RESET_THROTTLED, que só ocorre para e-mails existentes),
        // sempre respondemos com a MESMA mensagem genérica de sucesso. Isso evita
        // que um atacante descubra, pela resposta, se um e-mail está cadastrado.
        // Erros de validação (ex.: campo vazio ou formato inválido) continuam
        // sendo tratados normalmente pelo $request->validate() acima.
        return back()->with(
            'status',
            __('passwords.generic_sent')
        );
    }
}
