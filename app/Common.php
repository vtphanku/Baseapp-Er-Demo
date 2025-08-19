<?php
/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the frameworks'
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter4.github.io/CodeIgniter4/
 *
 * @version 2.3.1_620_f8a7b5b_2025-08-19_16:39:46
 * @package App
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

use CodeIgniter\HTTP\ResponseInterface;
use Config\Analytics;
use Config\SEO;
use Config\Services;
use Config\View;

if (!function_exists('baseView')) {
    /**
     * Grabs the current RendererInterface-compatible class
     * and tells it to render the specified view. Simply provides
     * a convenience method that can be used in Controllers,
     * libraries, and routed closures.
     *
     * NOTE: Does not provide any escaping of the data, so that must
     * all be handled manually by the developer.
     *
     * @param array $options Unused - reserved for third-party extensions.
     */
    function baseView(array $data = [], array $options = []): string
    {
        return frameWorkView('system/baseView', $data, $options);
    }
}

if (!function_exists('frameWorkView')) {
    /**
     * Grabs the current RendererInterface-compatible class
     * and tells it to render the specified view. Simply provides
     * a convenience method that can be used in Controllers,
     * libraries, and routed closures.
     *
     * NOTE: Does not provide any escaping of the data, so that must
     * all be handled manually by the developer.
     *
     * @param array $options Unused - reserved for third-party extensions.
     */
    function frameWorkView(string $view = '', array $data = [], array $options = []): string
    {
        $renderer = Services::FrameworkView();

        $saveData = config(View::class)->saveData;

        if (array_key_exists('saveData', $options)) {
            $saveData = (bool)$options['saveData'];
            unset($options['saveData']);
        }

        return $renderer->setData($data, 'raw')->render($view, $options, $saveData);
    }
}

if (!function_exists('accessDenied')) {
    /**
     * Sets the status code and body of the provided response to access denied.
     * @param ResponseInterface $response The response interface.
     * @return ResponseInterface The response interface.
     */
    function accessDenied(ResponseInterface $response): ResponseInterface
    {
        // Setting HTTP response code to 401: Unauthorized.
        $response->setStatusCode(401);
        $response->setBody(baseView([
            'application_navigation' => view('system/applicationNavigation'),
            'site' => [
                'pageTitle' => 'Access Denied'
            ],
            'analytics' => (new Analytics())->getAnalyticsRender(),
            'seo' => new SEO(),
            'content' => frameWorkView('system/accessDenied')
        ]));

        return $response;
    }
}

if (!function_exists('getCurrentUser')) {
    /**
     * Returns the current user object if it exists or null.
     * @return mixed|null The current user object or null if none exists.
     */
    function getCurrentUser(): mixed
    {
        if (!$_SESSION || empty($_SESSION['currentUser'])) {
            return null;
        }

        return $_SESSION['currentUser'];
    }
}
