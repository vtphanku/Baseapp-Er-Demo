<?php
/**
 * Provides the active build number of the application to the front end.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.2.0_132_72dcbd4_2023-02-13_13:37:14
 * @copyright Virginia Tech
 * @package App\Views
 */

// Do not put these together or the automatic versioning system will rip this file apart.
$charlist = '@' . 'version';

$build_version_parts = explode('_', ltrim(trim('
    @version 1.2.0_132_72dcbd4_2023-02-13_13:37:14
'), $charlist));

unset($build_version_parts[4], $build_version_parts[3]);

$build_version = implode('_', $build_version_parts);

/* Do not include the closing PHP tag. */
