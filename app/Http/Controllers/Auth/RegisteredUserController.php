<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $request->assertSecurityChecks();

        $user = User::create([
            'name' => $request->string('name')->trim()->toString(),
            'email' => $request->string('email')->trim()->lower()->toString(),
            'password' => $request->string('password')->toString(),
        ]);

        event(new Registered($user));

        return redirect()->route('login')
            ->with('auth_flash', [
                'type' => 'success',
                'title' => 'Conta criada!',
                'text' => 'Agora faça login para acessar o painel.',
            ]);
    }
}
