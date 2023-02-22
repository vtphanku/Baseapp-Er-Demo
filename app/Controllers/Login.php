<?php
/**
 * Login
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace App\Controllers;

use App\Controllers\Abstracted\SAITController;
use App\Traits\LogTrait;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Provides the login process for the user.
 * Note: The actual CAS login is handled within the filter for this controller.
 * @version 1.2.0_134_dc6f77a_2023-02-15_12:13:49
 * @package App\Controllers
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection PhpUnused
 */
class Login extends SAITController
{
    use LogTrait;

    public function index(): RedirectResponse
    {
        return redirect()->to(site_url());
    } // End index
} // End Login
