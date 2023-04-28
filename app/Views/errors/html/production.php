<?php
/**
 * Provides the main error page.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 1.3.0_157_cfdfa55_2023-04-28_15:44:46
 * @package App\Views\html
 * @copyright Virginia Tech, All Rights Reserved.
 */

print baseView([
    'content' => file_get_contents(__DIR__.DIRECTORY_SEPARATOR.'production_error_message.php')
]);
