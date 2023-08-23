<?php
/**
 * SEO Configurations
 * @noinspection PhpUnused
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace Config;

use App\Traits\EnvironmentTrait;
use CodeIgniter\Config\BaseConfig;

/**
 * Provides the Google Analytics configurations.
 * @version 1.5.0_179_19a8408_2023-08-23_14:58:43
 * @package App\Config
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Analytics extends BaseConfig
{
    // Use the environment trait.
    use EnvironmentTrait;

    /** @var string Defines where the Google Analytics view is located. */
    const GOOGLE_ANALYTICS_VIEW = 'system/googleAnalytics';

    /**
     * The Google Analytics measurement ID.
     * The measurement ID is obtained from the Google Analytics page under property and web stream details.
     * @var string The Google Analytics measurement ID.
     */
    private string $measurementID = '';

    /**
     * Returns the analytics render if the analytics is considered to be active.
     * @return string The analytics render.
     * @noinspection DuplicatedCode
     */
    public function getAnalyticsRender(): string
    {
        if (!$this->isActive()) {
            return '';
        }

        $data = [
            'measurementID' => $this->measurementID,
            'cookieDomain' => $_ENV['cookie.domain'],
            'cookiePath' => $_ENV['cookie.path']
        ];

        if (function_exists('frameWorkView')) {
            return frameWorkView(self::GOOGLE_ANALYTICS_VIEW, $data);
        }

        return view(self::GOOGLE_ANALYTICS_VIEW, $data);
    } // End getAnalyticsRender

    /**
     * Returns true if the analytics should be active in the application.
     * @return bool True if the analytics should be active.
     */
    public function isActive(): bool
    {
        return $this->is_environment_production()
            && !$this->is_running_locally()
            && !empty($this->measurementID)
            && isset($_ENV['cookie.domain'])
            && isset($_ENV['cookie.path']);
    } // End isActive
} // End Analytics
