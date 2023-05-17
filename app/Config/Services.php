<?php
/**
 * Services
 * @noinspection DuplicatedCode
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace Config;

use App\Libraries\CIDSAFSession;
use App\Services\FrameWorkView;
use CodeIgniter\Config\BaseService;
use CodeIgniter\Session\Handlers\Database\MySQLiHandler;
use CodeIgniter\Session\Handlers\Database\PostgreHandler;
use CodeIgniter\Session\Handlers\DatabaseHandler;
use CodeIgniter\Session\Session;
use Config\App;
use Config\Database;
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

    /**
     * Provides the framework view for when CIDSAF is used as a submodule.
     * @param bool $getShared Determines if this method will return a shared or new instance.
     * @return FrameWorkView|object
     * @noinspection PhpUnused
     */
    public static function FrameWorkView(bool $getShared = false)
    {
        if (!$getShared) {
            return new FrameWorkView();
        }

        return static::getSharedInstance('FrameWorkView');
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
     * @param  App|null  $config
     * @param  bool  $getShared
     * @return Session|CIDSAFSession|object
     * @noinspection PhpDeprecationInspection
     */
    public static function session(?App $config = null, bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('session', $config);
        }

        $config ??= config('App');
        assert($config instanceof App);

        $logger = AppServices::logger();

        /** @var SessionConfig|null $sessionConfig */
        $sessionConfig = config('Session');

        $driverName = $sessionConfig->driver ?? $config->sessionDriver;

        if ($driverName === DatabaseHandler::class) {
            $DBGroup = $sessionConfig->DBGroup ?? $config->sessionDBGroup ?? config(Database::class)->defaultGroup;
            $db      = Database::connect($DBGroup);

            $driver = $db->getPlatform();

            if ($driver === 'MySQLi') {
                $driverName = MySQLiHandler::class;
            } elseif ($driver === 'Postgre') {
                $driverName = PostgreHandler::class;
            }
        }

        $driver = new $driverName($config, AppServices::request()->getIPAddress());
        $driver->setLogger($logger);

        $session = new CIDSAFSession($driver, $config);
        $session->setLogger($logger);

        if (session_status() === PHP_SESSION_NONE) {
            $session->start();
        }

        return $session;
    } // End session
}
