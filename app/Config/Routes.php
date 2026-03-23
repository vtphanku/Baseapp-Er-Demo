<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
/** Default */
$routes->get('/', 'HomeVue::index');
/** -------------- */
/** API Restricted */
/** -------------- */

/** Employees */
$routes->options('Api/Restricted/Employees/index', 'Api\Restricted\EmployeesAPI::options');
$routes->get('Api/Restricted/Employees/index', 'Api\Restricted\EmployeesAPI::index');
$routes->post('Api/Restricted/Employees/index', 'Api\Restricted\EmployeesAPI::index');
$routes->put('Api/Restricted/Employees/index/(:num)', 'Api\Restricted\EmployeesAPI::index/$1');
$routes->delete('Api/Restricted/Employees/index/(:num)', 'Api\Restricted\EmployeesAPI::index/$1');

/** ER Cases */
$routes->options('Api/Restricted/ERCases/index', 'Api\Restricted\ERCasesAPI::options');
$routes->get('Api/Restricted/ERCases/index', 'Api\Restricted\ERCasesAPI::index');
$routes->post('Api/Restricted/ERCases/index', 'Api\Restricted\ERCasesAPI::index');
$routes->put('Api/Restricted/ERCases/index/(:num)', 'Api\Restricted\ERCasesAPI::index/$1');
$routes->delete('Api/Restricted/ERCases/index/(:num)', 'Api\Restricted\ERCasesAPI::index/$1');

/** ----------------- */
/** API NonRestricted */
/** ----------------- */
