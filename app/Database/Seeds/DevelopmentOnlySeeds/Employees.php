<?php

namespace App\Database\Seeds\DevelopmentOnlySeeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds the employees table with sample data for development use only.
 * Never run this seed in production.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Database\Seeds\DevelopmentOnlySeeds
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Employees extends Seeder
{
    /**
     * Executes the seed to insert sample employee records.
     * @return void
     */
    public function run(): void
    {
        $employees = [
            [
                'pid'        => 'jsmith',
                'first_name' => 'Jane',
                'last_name'  => 'Smith',
                'email'      => 'jsmith@vt.edu',
                'department' => 'Student Affairs',
                'job_title'  => 'Program Coordinator',
                'created_by' => 'system',
            ],
            [
                'pid'        => 'bdoe',
                'first_name' => 'Bob',
                'last_name'  => 'Doe',
                'email'      => 'bdoe@vt.edu',
                'department' => 'Housing and Residence Life',
                'job_title'  => 'Residence Director',
                'created_by' => 'system',
            ],
            [
                'pid'        => 'amartinez',
                'first_name' => 'Ana',
                'last_name'  => 'Martinez',
                'email'      => 'amartinez@vt.edu',
                'department' => 'Dining Services',
                'job_title'  => 'Operations Manager',
                'created_by' => 'system',
            ],
            [
                'pid'        => 'twilliams',
                'first_name' => 'Tom',
                'last_name'  => 'Williams',
                'email'      => 'twilliams@vt.edu',
                'department' => 'Recreational Sports',
                'job_title'  => 'Facilities Coordinator',
                'created_by' => 'system',
            ],
            [
                'pid'        => 'ljohnson',
                'first_name' => 'Lisa',
                'last_name'  => 'Johnson',
                'email'      => 'ljohnson@vt.edu',
                'department' => 'Health Center',
                'job_title'  => 'Administrative Specialist',
                'created_by' => 'system',
            ],
        ];

        $this->db->table('employees')->insertBatch($employees);
    }
} // End Employees

