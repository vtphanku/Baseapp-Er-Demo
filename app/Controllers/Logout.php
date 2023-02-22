<?php
/**
 * Logout
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace App\Controllers;

use App\Controllers\Abstracted\SAITController;
use App\Traits\CasTrait;
use App\Traits\LogTrait;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Provides the logout functionality for the application.
 * @version 1.2.0_134_dc6f77a_2023-02-15_12:13:49
 * @package App/Controllers
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection PhpUnused
 */
class Logout extends SAITController
{
    use CasTrait;
    use LogTrait;

    public function index(): RedirectResponse
    {
        $this->logoutUser();
        return redirect()->to(site_url());
    }
}
