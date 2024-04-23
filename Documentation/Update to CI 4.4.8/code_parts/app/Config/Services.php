/**
 * Provides the framework view for when CIDSAF is used as a submodule.
 * @param  bool  $getShared  Determines if this method will return a shared or new instance.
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
 * @param  bool  $getShared  Determines if this method will return a shared or new instance.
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

    $session = new CIDSAFSession($driver, $config);
    $session->setLogger($logger);

    if (session_status() === PHP_SESSION_NONE) {
        $session->start();
    }

    return $session;
} // End session