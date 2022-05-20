<?php
/**
 * Provides the active build number of the application to the front end.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_015_6705002_2022-05-20_14:27:50
 * @copyright Virginia Tech
 * @package App\Views
 */

// Do not put these together or the automatic versioning system will rip this file apart.
$charlist = '@' . 'version';

$build_version_parts = explode('_', ltrim(trim('
    @version 0.0.0.A_015_6705002_2022-05-20_14:27:50
'), $charlist));

unset($build_version_parts[4], $build_version_parts[3]);

$build_version = implode('_', $build_version_parts);

/* Do not include the closing PHP tag. */
