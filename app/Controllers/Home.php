<?php
/**
 * Home
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace App\Controllers;

use App\Controllers\Abstracted\SAITController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Psr\Log\LoggerInterface;

/**
 * Provides the default controller for the application.
 * @version 1.5.2_193_74a2082_2024-04-23_15:54:07
 * @package App\Controllers
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Home extends SAITController
{
    /**
     * Init Controller method.
     * @param  RequestInterface  $request  The incoming request.
     * @param  ResponseInterface  $response  The provided response object.
     * @param  LoggerInterface  $logger  The logger interface.
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);
    } // End initController

    /**
     * The index method for this controller.
     * @return ResponseInterface|string Access denied response or the manage user group render.
     */
    public function index()
    {
        /*
         * Section below shows how to check for the current user to have permission to this method in this controller.
         */

//        // Checking for one permission.
//        /** @noinspection PhpUndefinedFieldInspection */
//        if (!$this->request->currentUser->hasPermission('admin.registrations.manage')) {
//            $this->logAccessDenied($this->request);
//            return accessDenied($this->response);
//        }
//
//        // Checking for user has all required permissions.
//        /** @noinspection PhpUndefinedFieldInspection */
//        if (!$this->request->currentUser->hasPermissions([
//            'admin.user.manage',
//            'admin.user.create',
//            'admin.user.delete'
//        ])) {
//            $this->logAccessDenied($this->request);
//            return accessDenied($this->response);
//        }
//
//        // Checking to see if the user has at least one of the listed permissions.
//        /** @noinspection PhpUndefinedFieldInspection */
//        if (!$this->request->currentUser->hasOneOfPermissions([
//            'admin.user.manage',
//            'admin.user.create',
//            'admin.user.delete'
//        ])) {
//            $this->logAccessDenied($this->request);
//            return accessDenied($this->response);
//        }

        $recipient = ['phanku@vt.edu'];
        $content = "hello world";
        $emailer = Services::SAEmail();
        $emailer->quickSend(
            $recipient,
            "test",
            $content
        );

        die('done');

        // Logging the access granted to the user.
        $this->logAccessGranted($this->request);

        // Setting page title.
        $this->appData['site']['pageTitle'] = "Home";

        return baseView($this->appData);
    } // End Index
}
