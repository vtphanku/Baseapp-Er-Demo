<?php
/**
 * Provides a set of functions to assist with HTML forms.
 * @version 1.3.0_157_cfdfa55_2023-04-28_15:44:46
 * @package App\Helpers
 * @copyright Virginia Tech, All Rights Reserved.
 */

if (!function_exists('isInvalid')) {
    /**
     * @param  bool  $field
     * @return string
     */
    function isInvalid(bool $field): string
    {
        return $field ? 'is-invalid' : '';
    } // End generateUniqueHash
}
