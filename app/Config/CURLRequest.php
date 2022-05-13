<?php
/**
 * Provides the CURL request configurations.
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Config
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 * @noinspection PhpMissingFieldTypeInspection
 */

namespace Config;

use CodeIgniter\Config\BaseConfig;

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
     *
     * @var bool
     */
    public $shareOptions = true;
}
