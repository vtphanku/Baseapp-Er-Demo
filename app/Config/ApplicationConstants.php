<?php
/**
 * Provides the constants needed for the application.
 * @version 1.7.2_224_6a5abca_2025-03-21_13:43:42
 * @package App\Config
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection DuplicatedCode
 */

/*
 | --------------------------------------------------------------------
 | SAIT Constants
 | --------------------------------------------------------------------
 |
 | Constants to be used inside SAIT environments
 |
 */
defined('SAIT_LOGO') || define('SAIT_LOGO', ROOTPATH.'CIDSAF/public/fwa/image/VT-DSA-Logo.jpg');
defined('IS_BASE_APP') || define('IS_BASE_APP', true);

/*
|-----------------------------------------------------------------------------------------------------------------------
| Application log levels
| Note: The PHPStorm IDE will indicate that there are already log level constants defined but CI4 is not following
| the denoted standards of log levels. Use these log levels instead of the default PHP log levels.
|-----------------------------------------------------------------------------------------------------------------------
*/

defined('LOG_LEVEL_EMERGENCY') || define('LOG_LEVEL_EMERGENCY', 1);
defined('LOG_LEVEL_ALERT') || define('LOG_LEVEL_ALERT', 2);
defined('LOG_LEVEL_CRITICAL') || define('LOG_LEVEL_CRITICAL', 3);
defined('LOG_LEVEL_ERROR') || define('LOG_LEVEL_ERROR', 4);
defined('LOG_LEVEL_WARNING') || define('LOG_LEVEL_WARNING', 5);
defined('LOG_LEVEL_NOTICE') || define('LOG_LEVEL_NOTICE', 6);
defined('LOG_LEVEL_INFO') || define('LOG_LEVEL_INFO', 7);
defined('LOG_LEVEL_DEBUG') || define('LOG_LEVEL_DEBUG', 8);

/*
|-----------------------------------------------------------------------------------------------------------------------
| Database Error codes
|-----------------------------------------------------------------------------------------------------------------------
*/

defined('DATABASE_DUPLICATE_ENTRY') || define('DATABASE_DUPLICATE_ENTRY', 1062);

/*
|-----------------------------------------------------------------------------------------------------------------------
| Common limits
|-----------------------------------------------------------------------------------------------------------------------
*/

defined('DATABASE_MINIMUM_RECORD_ID') || define('DATABASE_MINIMUM_RECORD_ID', 1);
defined('NO_ERRORS') || define('NO_ERRORS', 0);


/*
|-----------------------------------------------------------------------------------------------------------------------
| Application Exception Codes
|-----------------------------------------------------------------------------------------------------------------------
*/

defined('INVALID_ARGUMENT_EXCEPTION') || define('INVALID_ARGUMENT_EXCEPTION', 11);
defined('DATABASE_ERROR_EXCEPTION') || define('DATABASE_ERROR_EXCEPTION', 12);
defined('RUNTIME_EXCEPTION') || define('RUNTIME_EXCEPTION', 13);
defined('NO_USER_EXCEPTION') || define('NO_USER_EXCEPTION', 14);
defined('CURL_EXCEPTION') || define('CURL_EXCEPTION', 15);
defined('CURL_HTTP_STATUS_EXCEPTION') || define('CURL_HTTP_STATUS_EXCEPTION', 16);
defined('UNEXPECTED_VALUE_EXCEPTION') || define('UNEXPECTED_VALUE_EXCEPTION', 17);
defined('EMAIL_SEND_EXCEPTION') || define('EMAIL_SEND_EXCEPTION', 18);

/*
|-----------------------------------------------------------------------------------------------------------------------
| Date Requirements
|-----------------------------------------------------------------------------------------------------------------------
*/

defined('REQUIRED_YEAR_CHARACTER_COUNT') || define('REQUIRED_YEAR_CHARACTER_COUNT', 4);
defined('REQUIRED_MIN_MONTH_NUMBER') || define('REQUIRED_MIN_MONTH_NUMBER', 1);
defined('REQUIRED_MAX_MONTH_NUMBER') || define('REQUIRED_MAX_MONTH_NUMBER', 12);
defined('REQUIRED_MIN_DAY_NUMBER') || define('REQUIRED_MIN_DAY_NUMBER', 1);

/*
|-----------------------------------------------------------------------------------------------------------------------
| HTTP server request methods
|-----------------------------------------------------------------------------------------------------------------------
*/

defined('HTTP_METHOD_GET') || define('HTTP_METHOD_GET', 'GET');
defined('HTTP_METHOD_POST') || define('HTTP_METHOD_POST', 'POST');
defined('HTTP_METHOD_PUT') || define('HTTP_METHOD_PUT', 'PUT');
defined('HTTP_METHOD_DELETE') || define('HTTP_METHOD_DELETE', 'DELETE');
defined('HTTP_METHOD_OPTIONS') || define('HTTP_METHOD_OPTIONS', 'OPTIONS');

/*
|-----------------------------------------------------------------------------------------------------------------------
| File system locations
|-----------------------------------------------------------------------------------------------------------------------
*/

defined('FILE_UPLOAD_PATH') || define('FILE_UPLOAD_PATH', WRITEPATH.'uploads/');

/*
|-----------------------------------------------------------------------------------------------------------------------
| Common views
|-----------------------------------------------------------------------------------------------------------------------
*/
defined('BASE_VIEW') || define('BASE_VIEW', 'system/baseView');
defined('EMAIL_DOMAIN_VT') || define('EMAIL_DOMAIN_VT', '@vt.edu');
defined('USER_ACCOUNT_DISABLE_EMAIL_SUBJECT') || define(
    'USER_ACCOUNT_DISABLE_EMAIL_SUBJECT',
    'User account disable warning'
);

defined('DIRECTORY_EMAIL_VIEWS') || define('DIRECTORY_EMAIL_VIEWS_ADMIN', 'email/');
defined('USER_ACCOUNT_DISABLE_EMAIL_VIEW') || define(
    'USER_ACCOUNT_DISABLE_EMAIL_VIEW',
    DIRECTORY_EMAIL_VIEWS_ADMIN . 'UserAccountDisableWarning'
);
