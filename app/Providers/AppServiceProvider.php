<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
        // Política de senha padrão para toda a validação que usar Password::defaults()
        // (registro e redefinição de senha, via Breeze). Em produção exige maiúscula/
        // minúscula e número; em dev/test só o mínimo de 8 caracteres.
        Password::defaults(function () {
            $rule = Password::min(8);

            return $this->app->isProduction() ? $rule->mixedCase()->numbers() : $rule;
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
