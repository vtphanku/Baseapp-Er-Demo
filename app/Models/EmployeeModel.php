<?php

namespace App\Models;

use App\Entities\EmployeeEntity;
use CodeIgniter\Model;

/**
 * Manages CRUD operations for the employees table.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class EmployeeModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'employees';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EmployeeEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'pid',
        'first_name',
        'last_name',
        'email',
        'department',
        'job_title',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'pid'        => 'required|max_length[30]',
        'first_name' => 'required|max_length[100]',
        'last_name'  => 'required|max_length[100]',
        'email'      => 'required|max_length[255]',
        'department' => 'required|max_length[255]',
        'job_title'  => 'required|max_length[255]',
        'created_by' => 'required',
        'updated_by' => 'permit_empty',
        'deleted_by' => 'permit_empty',
    ];

    protected $validationMessages  = [];
    protected $skipValidation      = false;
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
} // End EmployeeModel

