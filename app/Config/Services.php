<?php
/**
 * Defines the services configurations.
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace Config;

use App\Libraries\CIDSAFSession;
use App\Services\SAAutoUserManagement;
use App\Services\FrameWorkView;
use CodeIgniter\Config\BaseService;
use CodeIgniter\Session\Handlers\Database\MySQLiHandler;
use CodeIgniter\Session\Handlers\Database\PostgreHandler;
use CodeIgniter\Session\Handlers\DatabaseHandler;
use CodeIgniter\Session\Session;
use Config\Services as AppServices;
use Config\Session as SessionConfig;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /*
     * public static function example($getShared = true)
     * {
     *     if ($getShared) {
     *         return static::getSharedInstance('example');
     *     }
     *
     *     return new \CodeIgniter\Example();
     * }
     */

    /**
     * Provides the framework view for when CIDSAF is used as a submodule.
     * @param bool $getShared Determines if this method will return a shared or new instance.
     * @return FrameWorkView|object
     * @noinspection PhpUnused
     */
    public static function FrameWorkView(bool $getShared = true)
    {
        if (!$getShared) {
            return new FrameWorkView();
        }

        return static::getSharedInstance('FrameWorkView');
    } // End FrameWorkView

    /**
     * Provides the SAAutoUserManagement service.
     *
     * This service is used to manage user accounts automatically.
     * Use with $autoManager = service('SAAutoUserManagement');
     *
     * @param bool $getShared Determines if this method will return a shared or new instance.
     * @return SAAutoUserManagement|object
     * @noinspection PhpUnused
     */
    public static function SAUserAutoManagement(bool $getShared = false)
    {
        if (!$getShared) {
            return new SAAutoUserManagement();
        }

        return static::getSharedInstance('SAAutoUserManagement');
    } // End FrameWorkView

    //
    /** @noinspection PhpFullyQualifiedNameUsageInspection */

    /**
     * Provides the SAEmail service.
     *
     * This service extends the mailing services, adds in templating and dsa logo by default.
     * Use with $emailer = service('SAEmail');
     *
     * @param bool $getShared Determines if this method will return a shared or new instance.
     * @return \App\Services\SAEmail|object
     * @noinspection PhpUnused
     */
    public static function SAEmail(bool $getShared = false)
    {
        if (!$getShared) {
            return new \App\Services\SAEmail();
        }

        return static::getSharedInstance('SAEmail');
    } // End SAEmail

    /**
     * Return the session manager.
     *
     * @return Session
     * @noinspection PhpIncompatibleReturnTypeInspection
     * @noinspection DuplicatedCode
     */
    public static function session(?SessionConfig $config = null, bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('session', $config);
        }

        $config ??= config(SessionConfig::class);

        $logger = AppServices::logger();

        $driverName = $config->driver;

        if ($driverName === DatabaseHandler::class) {
            $DBGroup = $config->DBGroup ?? config(Database::class)->defaultGroup;
            $db = Database::connect($DBGroup);

            $driver = $db->getPlatform();

            if ($driver === 'MySQLi') {
                $driverName = MySQLiHandler::class;
            } elseif ($driver === 'Postgre') {
                $driverName = PostgreHandler::class;
            }
        }

        $driver = new $driverName($config, AppServices::request()->getIPAddress());
        $driver->setLogger($logger);

        // The CI4 session library was extended to provide a getter method for retrieving
        // the session driver from the CI session library to provide to PHPCas.
        //
        // $session = new Session($driver, $config);
        // $session->setLogger($logger);

        $session = new CIDSAFSession($driver, $config);
        $session->setLogger($logger);

        if (session_status() === PHP_SESSION_NONE) {
            // PHP Session emits the headers according to `session.cache_limiter`.
            // See https://www.php.net/manual/en/function.session-cache-limiter.php.
            // The headers are not managed by CI's Response class.
            // So, we remove CI's default Cache-Control header.
            AppServices::response()->removeHeader('Cache-Control');

            $session->start();
        }

        return $session;
    }
}
