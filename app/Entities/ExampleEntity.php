<?php
/**
 * Sample entity
 */

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Example entity
 * @version 1.5.0_176_0320989_2023-07-20_09:03:34
 * @package App\Entities
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ExampleEntity extends Entity
{
    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [];
}
