<?php

namespace App\Providers;

use App\Auth\UsuarioProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::provider('usuario-eloquent', function ($app) {
            return new UsuarioProvider($app['hash']);
        });

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Política de senha: mín. 6 caracteres, maiúscula, minúscula e caractere especial.
        Password::defaults(function () {
            return Password::min(6)
                ->mixedCase()
                ->symbols();
        });

        // TODO (fase de e-mail de produção/branding): customizar o e-mail de
        // redefinição de senha (notification nativa Illuminate\Auth\Notifications\
        // ResetPassword) com o template/paleta do bolão (verde/dourado, logo, tom
        // de voz em pt-br) usando:
        //
        //   \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(
        //       function (object $notifiable, string $token) {
        //           return (new \Illuminate\Notifications\Messages\MailMessage())
        //               ->subject('Redefinição de senha - Pitaquinho')
        //               ->view('emails.reset-password', [
        //                   'url' => url(route('password.reset', [
        //                       'token' => $token,
        //                       'email' => $notifiable->getEmailForPasswordReset(),
        //                   ], false)),
        //               ]);
        //       }
        //   );
        //
        // Não implementado nesta fase (Fase 5) por decisão do escopo aprovado.
    }
}
