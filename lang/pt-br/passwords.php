<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Linhas de idioma para redefinição de senha
    |--------------------------------------------------------------------------
    |
    | Mensagens padrão retornadas pelo password broker (link de redefinição
    | de senha), usadas em PasswordResetLinkController/NewPasswordController.
    |
    */

    'reset' => 'Sua senha foi redefinida.',
    'sent' => 'Enviamos por e-mail o link de redefinição de senha.',
    'throttled' => 'Aguarde antes de tentar novamente.',
    'token' => 'Esse token de redefinição de senha é inválido.',
    'user' => 'Não encontramos nenhum usuário com esse endereço de e-mail.',

    /*
    |--------------------------------------------------------------------------
    | Mensagem genérica anti-enumeração
    |--------------------------------------------------------------------------
    |
    | Usada em PasswordResetLinkController@store para responder sempre da mesma
    | forma ao pedido de "esqueci minha senha", exista ou não o e-mail informado.
    | Não usar as chaves "sent"/"user" acima diretamente nessa tela, pois elas
    | revelam se o e-mail está ou não cadastrado.
    |
    */
    'generic_sent' => 'Se esse e-mail estiver cadastrado, enviaremos um link para redefinição de senha.',

];
