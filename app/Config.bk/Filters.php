<?php
/**
 * Filters
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace Config;

use App\Filters\AuthGuardCASAPI;
use App\Filters\AuthGuardCASAPIPublic;
use App\Filters\AuthGuardCASPublic;
use App\Filters\AuthGuardCAS;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

/**
 * Provides the filters configurations.
 * @version 1.3.0_159_6828b77_2023-05-17_16:42:39
 * @package App\Config
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf' => CSRF::class,
        'toolbar' => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'authGuardCAS' => AuthGuardCAS::class,
        'authGuardCASAPI' => AuthGuardCASAPI::class,
        'authGuardCASPublic' => AuthGuardCASPublic::class,
        'authGuardCASAPIPublic' => AuthGuardCASAPIPublic::class,
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
        ],
        'after' => [
//            'toolbar' => [
//                'except' => [
//                    '/api/*',
//                ]
//            ],
            // 'honeypot',
            'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'post' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don’t expect could bypass the filter.
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     */
    public array $filters = [
        'authGuardCASPublic' => [
            'before' => [
                '/HomePublic',
            ],
        ],
        'authGuardCAS' => [
            'before' => [
                '/',
                '/HomeVue',
                '/HomeCas',
                '/HomePermissions',
            ],
            'after' => [
                '/',
                '/HomeCas',
                '/HomePermissions',
                '/HomeVue',
            ]
        ],
        'authGuardCASAPIPublic' => [
            'before' => [
                '/Api/NonRestricted/*',
            ],
            'after' => [
                '/Api/NonRestricted/*'
            ],
        ],
        'authGuardCASAPI' => [
            'before' => [
                '/Api/Restricted/*',
            ],
            'after' => [
                '/Api/Restricted/*'
            ],
        ],
    ];
}
