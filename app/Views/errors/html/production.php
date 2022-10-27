<?php
/**
 * Provides the main error page.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.0.1_100_814a0b1_2022-10-27_14:59:42
 * @package App\Views\html
 * @copyright Virginia Tech, All Rights Reserved.
 */

print baseView([
    'content' => file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . 'production_error_message.php')
]);
