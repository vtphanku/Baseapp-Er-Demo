<?php
/**
 * ImageThumbnails
 */

namespace App\Models;

use App\Entities\ImageThumbnail;
use CodeIgniter\Model;

/**
 * Provides the model for the image thumbnails.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ImageThumbnails extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'image_thumbnails';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    // protected $returnType       = 'array';
    protected $returnType       = ImageThumbnail::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id',
        'file_uploads_id',
        'name',
        'mime',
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
        'file_uploads_id' => 'required',
        'name' => 'required',
        'mime' => 'required',
        'pathName' => 'required',
        'created_by' => 'required',
    ];

    // Validation messages
    // @see https://codeigniter4.github.io/userguide/libraries/validation.html
    protected $validationMessages   = [
        'file_uploads_id' => 'ID must be provided.',
        'name' => 'Name must be provided.',
        'mime' => 'Mime Type must be provided.',
        'pathName' => 'Path must be provided.',
        'created_by' => 'Created by must be provided.'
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
