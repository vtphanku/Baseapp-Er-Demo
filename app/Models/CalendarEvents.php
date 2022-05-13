<?php
/**
 * Calendar events
 */

namespace App\Models;

use App\Entities\CalendarEvent;
use CodeIgniter\Model;
use DateInterval;
use DateTime;
use Exception;

/**
 * Provides the model for the calendar events table.
 * NOTE: This model does not use soft deletes.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CalendarEvents extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'calendar_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
//    protected $returnType       = 'array';
    protected $returnType       = CalendarEvent::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'start',
        'end',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    // @see https://codeigniter.com/user_guide/libraries/validation.html#available-rules
    protected $validationRules      = [
        'title' => 'required',
        'start' => 'required|valid_date[]',
        'end' => 'required|valid_date[]',
    ];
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
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
