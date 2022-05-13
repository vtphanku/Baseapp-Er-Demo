<?php
/**
 * User groups model.
 */

namespace App\Models;

use CodeIgniter\Model;

/**
 * Provides the user group permissions model.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class UserGroupPermissions extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'user_group_permissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [
        'translateGroupPermissions'
    ];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Adds the application's permission and permission label to the out going data set.
     * @param array $data The data in which to translate.
     * @return array The translated data.
     * @noinspection PhpMissingReturnTypeInspection
     */
    protected function translateGroupPermissions(array $data = [])
    {
        $permissions = new Permissions();
        array_walk($data['data'], function(&$item) use ($permissions)
        {
            $permission = $permissions->find($item['permission_id']);
            $item['permission'] = $permission['permission'];
            $item['permission_label'] = $permission['label'];
            return $item;
        });

        return $data;
    } // TranslateGroupPermissions
} // End UserGroupPermissions

/* Do not include closing PHP tag. */
