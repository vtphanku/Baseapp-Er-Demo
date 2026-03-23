<?php

namespace App\Database\Seeds\DevelopmentOnlySeeds;

use CodeIgniter\Database\Seeder;

/**
 * Runner seed that executes all development-only seeds. Never run in production.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Database\Seeds\DevelopmentOnlySeeds
 * @copyright Virginia Tech, All Rights Reserved.
 */
class RunDevOnlySeeds extends Seeder
{
    /**
     * Runs all development-only seeds.
     * @return void
     */
    public function run(): void
    {
        $this->call('App\Database\Seeds\DevelopmentOnlySeeds\Employees');
    }
} // End RunDevOnlySeeds

