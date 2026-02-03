<?php
/**
 * EnvironmentTrait
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 */

namespace App\Traits;

use RuntimeException;

/**
 * EnvironmentTrait
 * Provides methods for identifying the environment of the application.
 * @version 2.4.0_855_294ec94_2026-02-03_16:28:48
 * @package App\Traits
 * @copyright Virginia Tech, All Rights Reserved.
 */
trait EnvironmentTrait
{
    /**
     * Returns true if, and only if, the CI framework is set to production.
     * @return bool True if the CI framework is set to production.
     */
    function is_environment_production(): bool
    {
        return env('CI_ENVIRONMENT', 'development') === 'production';
    } // End _is_environment_production

    /**
     * Returns true if, and only if, the application is running on a local development environment.
     * @return bool True if the application is running on a local development environment.
     */
    function is_running_locally(): bool
    {
        return str_contains(env('app.baseURL', ""), 'localhost');
    } // End _is_running_locally

    /**
     * Returns the `cas.developer.pid` set in the `.env` file or NULL if not present or set.
     * @return string The PID.
     * @throws RuntimeException If the developer PID is not set and the application is running locally.
     * @noinspection PhpRedundantOptionalArgumentInspection
     */
    function fetch_developer_pid(): string
    {
        $pid = env('cas.developer.pid', null);

        if (empty($pid)) {
            throw new RuntimeException(lang('exception.runtime.developer.pid'), RUNTIME_EXCEPTION);
        }

        return $pid;
    } // End _fetch_developer_pid
} // End application_log
/* Do not include closing PHP tag. */
