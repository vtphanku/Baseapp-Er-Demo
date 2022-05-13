<?php
/**
 * Application Configuration model.
 * @noinspection PhpUnused
 */

namespace App\Models;

use App\Entities\ApplicationConfiguration;
use CodeIgniter\Model;

/**
 * Provides the application configurations model.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ApplicationConfigurations extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'application_configurations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    // protected $returnType       = 'array';
    protected $returnType       = ApplicationConfiguration::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'label',
        'key',
        'value',
        'created_by',
        'updated_by'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'key' => 'required|is_unique[application_configurations.key]',
        'label' => 'required',
        'value' => 'required',
    ];

    protected $validationMessages   = [
        'key' => 'Key must be provided and unique.',
        'label' => 'Label must be provided.',
        'value' => 'Value must be provided.',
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
