<?php
/**
 * Initializes the data needed for the application to run.
 */

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Initializes the data needed for the application to run.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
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
