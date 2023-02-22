<?php
/**
 * Provides a set of functions to assist with HTML forms.
 * @version 1.3.0_136_6354218_2023-02-22_13:13:07
 * @package App\Helpers
 * @copyright Virginia Tech, All Rights Reserved.
 */

if (!function_exists('isInvalid')) {
    /**
     * @param bool $field
     * @return string
     */
    function isInvalid(bool $field): string
    {
        return $field ? 'is-invalid' : '';
    } // End generateUniqueHash
}
