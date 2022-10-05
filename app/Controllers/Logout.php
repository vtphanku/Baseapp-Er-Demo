<?php

namespace App\Controllers;

use App\Controllers\Abstracted\SAITController;
use App\Traits\CasTrait;
use App\Traits\LogTrait;
use CodeIgniter\HTTP\RedirectResponse;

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
