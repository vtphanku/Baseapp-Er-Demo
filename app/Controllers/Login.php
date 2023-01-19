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
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.0.1_083_998ded0_2022-10-05_08:33:57
 * @package App\Controllers
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Login extends SAITController
{
    use LogTrait;

    public function index(): RedirectResponse
    {
        return redirect()->to(site_url());
    } // End index
} // End Login
