<?php
/**
 * Home
 */

namespace App\Controllers;

use App\Controllers\Abstracted\BaseController;

/**
 *
 * @author
 * @version 1.0.0_041_9147c3c_2022-06-08_13:22:50
 * @package
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Home extends BaseController
{
    /**
     * The index method for this controller.
     * @return string The rendered view.
     */
    public function index()
    {
        return baseView();
    }
}
