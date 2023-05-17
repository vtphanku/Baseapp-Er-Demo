<?php
/**
 * Honeypot
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 */

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Honeypot Configuration
 * @version 1.3.0_159_6828b77_2023-05-17_16:42:39
 * @package App\Config
 * @copyright Virginia Tech, All Rights Reserved.
 */
class Honeypot extends BaseConfig
{
    /**
     * Makes Honeypot visible or not to human
     */
    public bool $hidden = true;

    /**
     * Honeypot Label Content
     */
    public string $label = 'Fill This Field';

    /**
     * Honeypot Field Name
     */
    public string $name = 'honeypot';

    /**
     * Honeypot HTML Template
     */
    public string $template = '<label>{label}</label><input type="text" name="{name}" value="">';

    /**
     * Honeypot container
     *
     * If you enabled CSP, you can remove `style="display:none"`.
     */
    public string $container = '<div style="display:none">{template}</div>';

    /**
     * The id attribute for Honeypot container tag
     *
     * Used when CSP is enabled.
     */
    public string $containerId = 'hpc';
}
