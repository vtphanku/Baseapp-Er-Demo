<?php
/**
 * Provides the active build number of the application to the front end.
 * @version 2.3.0_575_18f1b9b_2025-08-07_15:09:24
 * @copyright Virginia Tech
 * @package App\Views
 */

// Do not put these together or the automatic versioning system will rip this file apart.
$charlist = '@' . 'version';

$build_version_parts = explode('_', ltrim(trim('
    @version 2.3.0_575_18f1b9b_2025-08-07_15:09:24
'), $charlist));

unset($build_version_parts[4], $build_version_parts[3]);

$build_version = implode('_', $build_version_parts);

/* Do not include the closing PHP tag. */
