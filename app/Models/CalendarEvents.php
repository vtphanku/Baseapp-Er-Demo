<?php
/**
 * Calendar events
 */

namespace App\Models;

use App\Entities\CalendarEvent;
use CodeIgniter\Model;

/**
 * Provides the model for the calendar events table.
 * NOTE: This model does not use soft deletes.
 * @version 1.3.0_136_6354218_2023-02-22_13:13:07
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CalendarEvents extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'calendar_events';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = CalendarEvent::class;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    protected $allowedFields = [
        'title',
        'start',
        'end',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    // @see https://codeigniter.com/user_guide/libraries/validation.html#available-rules
    protected $validationRules = [
        'title' => 'required',
        'start' => 'required|valid_date[]',
        'end' => 'required|valid_date[]',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
}
