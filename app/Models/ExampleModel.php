<?php
/**
 * Example model
 */

namespace App\Models;

use App\Entities\ExampleEntity;
use CodeIgniter\Model;

/**
 * Example model
 * NOTE: This model does not use soft deletes.
 * @version 1.5.0_176_0320989_2023-07-20_09:03:34
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ExampleModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'sample_model';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = ExampleEntity::class;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    protected $allowedFields = [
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
        'created_by' => 'required',
        'updated_by' => 'permit_empty',
        'deleted_by' => 'permit_empty',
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
