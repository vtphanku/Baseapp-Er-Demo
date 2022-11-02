<?php
/**
 * Logout
 */

namespace App\Controllers;

use App\Controllers\Abstracted\SAITController;
use App\Traits\CasTrait;
use App\Traits\LogTrait;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Provides the logout functionality for the application.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.0.1_102_75b018b_2022-11-02_13:01:51
 * @package App/Controllers
 * @copyright Virginia Tech, All Rights Reserved.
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
