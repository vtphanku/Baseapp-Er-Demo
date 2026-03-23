<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds the ER Case Tracker permissions and assigns them to the Admin user group.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Database\Seeds
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ERPermissions extends Seeder
{
    /**
     * Inserts ER-specific permissions and assigns them to the Admin group (id=1).
     * @return void
     */
    public function run(): void
    {
        $permissions = [
            [
                'id'         => 17,
                'permission' => 'er.case.view',
                'label'      => 'View ER cases',
                'created_by' => 'system',
            ],
            [
                'id'         => 18,
                'permission' => 'er.case.create',
                'label'      => 'Create ER cases',
                'created_by' => 'system',
            ],
            [
                'id'         => 19,
                'permission' => 'er.case.edit',
                'label'      => 'Edit ER cases',
                'created_by' => 'system',
            ],
            [
                'id'         => 20,
                'permission' => 'er.case.delete',
                'label'      => 'Delete ER cases',
                'created_by' => 'system',
            ],
            [
                'id'         => 21,
                'permission' => 'er.admin',
                'label'      => 'ER admin (full access)',
                'created_by' => 'system',
            ],
            [
                'id'         => 22,
                'permission' => 'er.employee.manage',
                'label'      => 'Manage employees',
                'created_by' => 'system',
            ],
        ];

        foreach ($permissions as $permission) {
            // Use INSERT IGNORE so re-running this seed is safe.
            $this->db->query(
                "INSERT IGNORE INTO `permissions` (`id`, `permission`, `label`, `created_by`) VALUES (?, ?, ?, ?)",
                [
                    $permission['id'],
                    $permission['permission'],
                    $permission['label'],
                    $permission['created_by'],
                ]
            );
        }

        // Assign all ER permissions to the Admin group (user_group_id = 1).
        $groupPermissions = [17, 18, 19, 20, 21, 22];

        foreach ($groupPermissions as $permissionId) {
            $this->db->query(
                "INSERT IGNORE INTO `user_group_permissions` (`user_group_id`, `permission_id`, `created_by`) VALUES (1, ?, 'system')",
                [$permissionId]
            );
        }
    }
} // End ERPermissions

