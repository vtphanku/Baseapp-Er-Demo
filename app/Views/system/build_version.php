<?php
/**
 * Provides the active build number of the application to the front end.
 * @version 2.1.0_428_9421428_2025-05-29_12:40:14
 * @copyright Virginia Tech
 * @package App\Views
 */

// Do not put these together or the automatic versioning system will rip this file apart.
$charlist = '@' . 'version';

$build_version_parts = explode('_', ltrim(trim('
    @version 2.1.0_428_9421428_2025-05-29_12:40:14
'), $charlist));

unset($build_version_parts[4], $build_version_parts[3]);

$build_version = implode('_', $build_version_parts);

/* Do not include the closing PHP tag. */
