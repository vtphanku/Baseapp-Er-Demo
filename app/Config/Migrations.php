<?php
/**
 * Provides the migration configurations.
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Config
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 * @noinspection PhpMissingFieldTypeInspection
 */

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Migrations extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Enable/Disable Migrations
     * --------------------------------------------------------------------------
     *
     * Migrations are enabled by default.
     *
     * You should enable migrations whenever you intend to do a schema migration
     * and disable it back when you're done.
     *
     * @var bool
     */
    public $enabled = true;

    /**
     * --------------------------------------------------------------------------
     * Migrations Table
     * --------------------------------------------------------------------------
     *
     * This is the name of the table that will store the current migrations state.
     * When migrations runs it will store in a database table which migration
     * level the system is at. It then compares the migration level in this
     * table to the $config['migration_version'] if they are not the same it
     * will migrate up. This must be set.
     *
     * @var string
     */
    public $table = 'migrations';

    /**
     * --------------------------------------------------------------------------
     * Timestamp Format
     * --------------------------------------------------------------------------
     *
     * This is the format that will be used when creating new migrations
     * using the CLI command:
     *   > php spark migrate:create
     *
     * Typical formats:
     * - YmdHis_
     * - Y-m-d-His_
     * - Y_m_d_His_
     *
     * @var string
     */
    public $timestampFormat = 'Y-m-d-His_';
}
