<?php

namespace App\Models;

use App\Entities\ERCaseEntity;
use CodeIgniter\Model;

/**
 * Manages CRUD operations for the er_cases table.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ERCaseModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'er_cases';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ERCaseEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'case_number',
        'employee_id',
        'case_type',
        'status',
        'description',
        'assigned_to',
        'opened_date',
        'closed_date',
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
        'case_number' => 'required|max_length[50]',
        'employee_id' => 'required|integer',
        'case_type'   => 'required|max_length[100]',
        'status'      => 'required|max_length[50]',
        'description' => 'required',
        'assigned_to' => 'required|max_length[30]',
        'opened_date' => 'required|valid_date',
        'closed_date' => 'permit_empty|valid_date',
        'created_by'  => 'required',
        'updated_by'  => 'permit_empty',
        'deleted_by'  => 'permit_empty',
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

    /**
     * Returns all ER cases joined with employee information.
     * @return array The list of ER cases with employee data.
     */
    public function findAllWithEmployee(): array
    {
        return $this->select(
            'er_cases.*, employees.first_name, employees.last_name, employees.pid as employee_pid,
             employees.department, employees.job_title,
             CONCAT(employees.first_name, \' \', employees.last_name) AS employee_name'
        )
            ->join('employees', 'employees.id = er_cases.employee_id')
            ->findAll();
    }
} // End ERCaseModel

