<?php
/**
 * Provides the filters configurations.
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Config
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpMissingFieldTypeInspection
 * @noinspection DuplicatedCode
 */

namespace Config;

use App\Filters\AuthGuardCASAPI;
use App\Filters\AuthGuardCASAPIPublic;
use App\Filters\AuthGuardCASPublic;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;
use App\Filters\AuthGuardCAS;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     *
     * @var array
     */
    public $aliases = [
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
     *
     * @var array
     */
    public $globals = [
        'before' => [
            // 'honeypot',
            'csrf',
            'invalidchars',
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
     * 'post' => ['csrf', 'throttle']
     *
     * @var array
     */
    public $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     *
     * @var array
     */
    public $filters = [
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
