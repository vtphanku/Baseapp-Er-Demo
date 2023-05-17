<?php
/**
 * CURLRequest
 * @noinspection PhpUnused
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Provides the CURLRequest configurations.
 * @version 1.3.0_159_6828b77_2023-05-17_16:42:39
 * @package App\Config
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CURLRequest extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * CURLRequest Share Options
     * --------------------------------------------------------------------------
     *
     * Whether share options between requests or not.
     *
     * If true, all the options won't be reset between requests.
     * It may cause an error request with unnecessary headers.
     */
    public bool $shareOptions = true;
}
