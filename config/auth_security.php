<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Limites de tentativas por IP (anti brute-force / credential stuffing)
    |--------------------------------------------------------------------------
    */
    'ip_max_attempts_per_minute' => (int) env('AUTH_IP_MAX_ATTEMPTS', 20),

    /*
    | E-mails distintos testados pelo mesmo IP em uma janela curta.
    */
    'credential_stuffing_email_threshold' => (int) env('AUTH_STUFFING_THRESHOLD', 5),
    'credential_stuffing_window_seconds' => (int) env('AUTH_STUFFING_WINDOW', 60),

    /*
    | Bloqueio temporário do IP após padrão de stuffing detectado (segundos).
    */
    'ip_block_duration_seconds' => (int) env('AUTH_IP_BLOCK_SECONDS', 3600),

    /*
    | Viagem impossível: países diferentes em menos de X minutos disparam alerta.
    */
    'impossible_travel_minutes' => (int) env('AUTH_IMPOSSIBLE_TRAVEL_MINUTES', 30),

    /*
    | Continentes considerados "distantes" para heurística de viagem impossível.
    */
    'continent_map' => [
        'BR' => 'SA', 'AR' => 'SA', 'CL' => 'SA', 'CO' => 'SA', 'PE' => 'SA',
        'US' => 'NA', 'CA' => 'NA', 'MX' => 'NA',
        'GB' => 'EU', 'DE' => 'EU', 'FR' => 'EU', 'ES' => 'EU', 'PT' => 'EU', 'IT' => 'EU',
        'JP' => 'AS', 'CN' => 'AS', 'IN' => 'AS', 'KR' => 'AS', 'SG' => 'AS',
        'AU' => 'OC', 'NZ' => 'OC',
        'ZA' => 'AF', 'NG' => 'AF', 'EG' => 'AF',
    ],

];
