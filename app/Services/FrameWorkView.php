<?php
/**
 * FrameWorkView service
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace App\Services;

use App\Traits\LogTrait;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\View\View;

/**
 * Provides the default email service for SA application.
 * This class is made available via Config/Services.php in a public static function.
 * Use this service as follows: $emailer = \Config\Services::SAEmail() to get method hinting
 * Alternatively you can call: $emailer = service('SAEmail') but will not show available methods etc.
 * Email configurations are loaded in from the Application Configurations database table.
 * @version 1.3.0_136_6354218_2023-02-22_13:13:07
 * @package App\Services
 * @copyright Virginia Tech, All Rights Reserved.
 * @property RequestInterface $request The object that represents the current request.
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
        /** @noinspection PhpParamsInspection */
        parent::__construct(config('View'));

        $this->viewPath = ROOTPATH . 'CIDSAF/app/Views/';
        $this->logMessage("View path set to $this->viewPath");

    } // End __construct
} // End FrameWorkView

/* Do not include closing PHP tag. */
