<?php
/**
 * Provides the sample users seeds.
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 * @noinspection SqlNoDataSourceInspection
 * @noinspection SqlDialectInspection
 * @noinspection DuplicatedCode
 */

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Provides an optional seeds for adding fake users into the users table.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Database\Seeds
 * @copyright Virginia Tech, All Rights Reserved.
 */
class SampleUsers extends Seeder
{
    /**
     * Executes the running the seeds up.
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'pid' => 'superman',
                'enabled' => 1,
                'user_group_id' => 1,
                'first_name' => 'Super',
                'last_name' => 'Man',
                'created_by' => 'phanku'
            ],
            [
                'pid' => 'wonderwoman',
                'enabled' => 1,
                'user_group_id' => 1,
                'first_name' => 'Wonder',
                'last_name' => 'Woman',
                'created_by' => 'phanku'
            ],
            [
                'pid' => 'batman',
                'enabled' => 1,
                'user_group_id' => 1,
                'first_name' => 'Bat',
                'last_name' => 'Man',
                'created_by' => 'phanku'
            ],
            [
                'pid' => 'theatom',
                'enabled' => 1,
                'user_group_id' => 1,
                'first_name' => 'The',
                'last_name' => 'Atom',
                'created_by' => 'phanku'
            ],
        ];

        foreach($data as $item) {
            $this->db->table('users')->insert($item);
        }
    }
}
