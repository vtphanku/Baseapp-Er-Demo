<?php
/**
 * Initializes the data needed for the application to run.
 */

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Initializes the data needed for the application to run.
 * @version 1.2.0_134_dc6f77a_2023-02-15_12:13:49
 * @package App\Database\Seeds
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Initialize extends Seeder
{
    /**
     * Executes the running the seeds batch up.
     * @return void
     */
    public function run()
    {
        $this->call('App\Database\Seeds\FWInitialize');

        // Place application specific migrations here.
        // $this->call('App\Database\Seeds\application_seed');
    }
}
