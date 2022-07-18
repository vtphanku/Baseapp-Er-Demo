<?php
/**
 * Provides a set of functions to assist with HTML forms.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.0.0_067_7063974_2022-07-18_15:26:26
 * @package App\Helpers
 * @copyright Virginia Tech, All Rights Reserved.
 */

if (! function_exists('isInvalid')) {
    /**
     * @param bool $field
     * @return string
     */
    function isInvalid(bool $field): string
    {
        return $field ? 'is-invalid' : '';
    } // End generateUniqueHash
}