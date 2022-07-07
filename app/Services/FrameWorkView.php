<?php
/**
 * SAEmail service
 */

namespace App\Services;

use App\Traits\LogTrait;
use CodeIgniter\View\View;

/**
 * Provides the default email service for SA application.
 * This class is made available via Config/Services.php in a public static function.
 * Use this service as follows: $emailer = \Config\Services::SAEmail() to get method hinting
 * Alternatively you can call: $emailer = service('SAEmail') but will not show available methods etc.
 * Email configurations are loaded in from the Application Configurations database table.
 *
 * @author Matthew Martin <matthewmartin@vt.edu>
 * @version 1.0.0_064_ff85589_2022-07-07_13:40:24
 * @package App\Services
 * @copyright Virginia Tech, All Rights Reserved.
 * @property $request The object that represents the current request.
 */
class FrameWorkView extends View
{
    // Using the logging trait.
    use LogTrait;

    /**
     * Add the DSA logo in the constructor and not in the email preparation to prevent duplicating it as an attachment.
     */
    public function __construct()
    {
        parent::__construct(config('View'));

        $this->viewPath = ROOTPATH . 'CIDSAF/app/Views/';
        $this->_log_message("View path set to ROOTPATH . /CIDSAF/app/Views.");
    } //__construct
} //SAEmail

/* Do not include closing PHP tag. */
