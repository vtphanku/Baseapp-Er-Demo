<?php
/**
 * User model
 */

namespace App\Models;

use App\Entities\FileUpload;
use CodeIgniter\Model;

/**
 * Provides the model for the users.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class FileUploads extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'file_uploads';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    // protected $returnType       = 'array';
    protected $returnType       = FileUpload::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id',
        'originalName',
        'name',
        'originalMimeType',
        'size',
        'pathName',
        'created_at',
        'created_by',
        'updated_at',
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
        'path' => 'required',
        'originalMimeType' => 'required',
    ];

    // Validation messages
    // @see https://codeigniter4.github.io/userguide/libraries/validation.html
    protected $validationMessages   = [
        'pid' => 'PID must be provided.',
        'path' => 'Path must be provided',
        'originalMimeType' => 'Mime Type must be provided.',
    ];

    protected $skipValidation       = true;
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
