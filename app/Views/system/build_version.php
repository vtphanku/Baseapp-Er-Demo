<?php
/**
 * Provides the active build number of the application to the front end.
 * @version 1.7.2_229_d1df6d5_2025-03-28_09:38:44
 * @copyright Virginia Tech
 * @package App\Views
 */

// Do not put these together or the automatic versioning system will rip this file apart.
$charlist = '@' . 'version';

$build_version_parts = explode('_', ltrim(trim('
    @version 1.7.2_229_d1df6d5_2025-03-28_09:38:44
'), $charlist));

unset($build_version_parts[4], $build_version_parts[3]);

$build_version = implode('_', $build_version_parts);

/* Do not include the closing PHP tag. */
