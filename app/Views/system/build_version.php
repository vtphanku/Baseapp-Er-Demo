<?php
/**
 * Provides the active build number of the application to the front end.
 * @version 1.7.1_231_230a4d5_2024-12-05_14:54:57
 * @copyright Virginia Tech
 * @package App\Views
 */

// Do not put these together or the automatic versioning system will rip this file apart.
$charlist = '@' . 'version';

$build_version_parts = explode('_', ltrim(trim('
    @version 1.7.1_231_230a4d5_2024-12-05_14:54:57
'), $charlist));

unset($build_version_parts[4], $build_version_parts[3]);

$build_version = implode('_', $build_version_parts);

/* Do not include the closing PHP tag. */
