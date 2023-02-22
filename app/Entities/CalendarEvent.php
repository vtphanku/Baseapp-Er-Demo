<?php
/**
 * Calendar Event Entity
 */

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Provides the calendar event entity
 * @version 1.2.0_134_dc6f77a_2023-02-15_12:13:49
 * @package App\Entities
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CalendarEvent extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [];
}
