<?php
/**
 * Provides the human-readable responses for the API controllers.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Language;
 * @copyright Virginia Tech, All Rights Reserved.
 */

// override core en language system validation or define your own en language validation message
return [

    // -- General --
    // Errors
    'error.method' => 'Method is not supported.',
    'error.no.resource' => 'Resource could not be found.',
    'error.forbidden' => 'You do either do not have permission or have tried to access a resource incorrectly.',
    'error.invalid.pid' => 'The PID provided is not a valid PID.',
    'error.duplicate.pid' => 'The PID provided is already in use.',
    'error.server.error' => 'The server has encountered an unknown error.',
    'error.invalid.id' => 'The ID provide is not valid.',
    'error.validation' => 'The provided resource does not meet validation.',
    'error.validation.read' => 'The request has invalid arguments.',
];
