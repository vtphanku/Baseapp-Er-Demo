<?php
/**
 * Services
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 */

namespace Config;

use App\Libraries\CIDSAFSession;
use CodeIgniter\Config\BaseService;
use Config\Services as AppServices;
use CodeIgniter\Session\Handlers\DatabaseHandler;
use CodeIgniter\Session\Handlers\Database\MySQLiHandler;
use CodeIgniter\Session\Handlers\Database\PostgreHandler;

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
 *
 * @version 1.3.0_159_6828b77_2023-05-17_16:42:39
 * @package App\Config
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

    //This service extends the mailing services, adds in templating and dsa logo by default.
    //Use with $emailer = service('SAEmail');
    public static function SAEmail($getShared = false)
    {
        if (!$getShared) {
            /** @noinspection PhpFullyQualifiedNameUsageInspection */
            return new \App\Services\SAEmail();
        }

        return static::getSharedInstance('SAEmail');
    }

    //This service extends the mailing services, adds in templating and dsa logo by default.
    //Use with $emailer = service('SAEmail');
    public static function FrameWorkView($getShared = false)
    {
        if (!$getShared) {
            /** @noinspection PhpFullyQualifiedNameUsageInspection */
            return new \App\Services\FrameWorkView();
        }

        return static::getSharedInstance('FrameWorkView');
    }

    /**
     * Return the session manager.
     *
     * @return Session
     * @noinspection DuplicatedCode
     */
    public static function session(?App $config = null, bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('session', $config);
        }

        $config ??= config('App');
        $logger = AppServices::logger();

        $driverName = $config->sessionDriver;

        if ($driverName === DatabaseHandler::class) {
            $DBGroup = $config->sessionDBGroup ?? config(Database::class)->defaultGroup;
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

        /** @noinspection PhpParamsInspection */
        $session = new CIDSAFSession($driver, $config);
        $session->setLogger($logger);

        if (session_status() === PHP_SESSION_NONE) {
            $session->start();
        }

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $session;
    }
}
