<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    public $aliases = [
        'csrf'     => CSRF::class,
        'toolbar'  => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth' => \App\Filters\AuthFilter::class,
        'noauth' => \App\Filters\NoAuthFilter::class,
        'cors' => \App\Filters\CorsFilter::class,
    ];

    public $globals = [
        'before' => [
            // 'csrf', // COMMENT THIS LINE FOR TESTING
            'invalidchars',
        ],
        'after' => [
            'toolbar',
            'secureheaders',
        ],
    ];

    public $methods = [];

    public $filters = [
        'auth' => [
            'before' => ['admin/*'],
        ],
        'noauth' => [
            'before' => ['admin/login', 'admin/processLogin']
        ],
        'cors' => [
            'before' => ['api/*']
        ]
    ];
}