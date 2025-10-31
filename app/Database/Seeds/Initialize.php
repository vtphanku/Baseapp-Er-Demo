<?php
/**
 * Initializes the data needed for the application to run.
 */

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Initializes the data needed for the application to run.
 * @version 2.3.1_779_025df3b_2025-10-31_16:36:20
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

        // Place application specific migrations here.
        // $this->call('App\Database\Seeds\application_seed');
    }
}
