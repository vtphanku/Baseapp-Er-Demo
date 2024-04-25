<?php
/**
 * Provides the SEO configurations for the application.
 * @version 1.7.1_201_fd3b708_2024-04-25_08:50:03
 * @package App\Config
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 */

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Provides the configurations for the application's SEO.
 * @version 1.7.1_201_fd3b708_2024-04-25_08:50:03
 * @package App\Config
 * @copyright Virginia Tech, All Rights Reserved.
 */
class SEO extends BaseConfig
{
    /** @var string The name of the site/application. */
    public string $siteName = "baseapp";

    /** @var string The SEO keywords for the application. */
    public string $keywords = "Baseapp,Student Affairs,Virginia Tech";

    /** @var string The SEO description. */
    public string $description = "The Division of Student Affairs' mission is to promote students learning, life skills, and personal growth through a
    strong focus on holistic student development and collaborative partnerships that deliver superior service to,
    and care for, students in the spirit of Ut Prosim.";

    /** @var string URL to image for use in SEO. */
    public string $thumbnail = "images/VTLogos_for_twitter.png";
}
