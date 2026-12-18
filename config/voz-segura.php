<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Credenciais do painel administrativo (HTTP Basic Auth)
    |--------------------------------------------------------------------------
    | Lidas pelo middleware AdminBasicAuth. Em produção, defina no
    | files/.env.production do projeto Ansible.
    */
    'admin_user'     => env('ADMIN_USER'),
    'admin_password' => env('ADMIN_PASSWORD'),
];