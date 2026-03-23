<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Represents a single ER case record.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Entities
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ERCaseEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id'          => 'integer',
        'employee_id' => 'integer',
    ];
} // End ERCaseEntity

