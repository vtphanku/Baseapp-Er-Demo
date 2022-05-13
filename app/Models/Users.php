<?php
/**
 * User model
 */

namespace App\Models;

use App\Entities\User;
use CodeIgniter\Model;

/**
 * Provides the model for the users.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Users extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    // protected $returnType       = 'array';
    protected $returnType       = User::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id',
        'pid',
        'enabled',
        'user_group_id',
        'first_name',
        'last_name',
        'last_login',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    // @see https://codeigniter4.github.io/userguide/libraries/validation.html
    protected $validationRules      = [
        'pid' => 'required|is_unique[users.pid]',
        'user_group_id' => 'required|numeric|greater_than[0]',
        'first_name' => 'required|alpha',
        'last_name' => 'required|alpha',
    ];

    // Validation messages
    // @see https://codeigniter4.github.io/userguide/libraries/validation.html
    protected $validationMessages   = [
        'pid' => 'PID must be provided.',
        'user_group_id' => 'User group ID must be provided and a valid ID.',
        'first_name' => 'First name must be provided.',
        'last_name' => 'Last name must be provided.',
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
