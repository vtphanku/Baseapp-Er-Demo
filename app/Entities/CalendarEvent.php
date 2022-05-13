<?php
/**
 * Calendar Event Entity
 */

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Provides the calendar event entity
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Entities
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CalendarEvent extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];
}
