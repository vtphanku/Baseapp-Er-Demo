<?php
/**
 * Initializes the data needed for the application to run.
 */

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Initializes the data needed for the application to run.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Database\Seeds
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Initialize extends Seeder
{
    /**
     * Executes the running the seeds batch up.
     * @return void
     */
    public function run(): void
    {
        $this->call('App\Database\Seeds\FWInitialize');

        // Application-specific seeds.
        $this->call('App\Database\Seeds\ERPermissions');
    }
}
