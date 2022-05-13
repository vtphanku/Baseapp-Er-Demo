<?php
/**
 * Provides the human-readable responses for the Exceptions.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Language;
 * @copyright Virginia Tech, All Rights Reserved.
 */

// override core en language system validation or define your own en language validation message
return [

    // -- General --
    //InvalidArgumentExceptions
    'invalid.data' => 'Specified data is empty or is not of the expected type.',
    'invalid.argument' => 'Argument specified is not of allowed option.',
    'invalid.directory' => 'Directory does not exist.',
    'invalid.limit' => 'Specified limit is invalid.',
    'invalid.pid' => 'PID is empty or is not of type string.',
    'invalid.email.address' => 'The email address specified is not valid.',

    // RuntimeExceptions
    'runtime.developer.pid' => 'The developer PID is not set in the env.',
    'runtime.file.exist' => 'Attempted to download a file that does not exist on the file system.',
    'runtime.file.size' => 'Fetching of filesize failed.',
    'runtime.file.upload' => 'Files were attempted to be uploaded but the never made into the temp directory',
    'runtime.file.bad' => 'An attempt to modify a non-uploaded file occurred.',
    'runtime.file.generic' => 'An unknown error occurred while moving an uploaded file.',
    'runtime.invalid.file' => 'The file being parsed is not of the correct format.',
    'runtime.email.not.sent' => 'The out going email was not able to be sent.',
    'runtime.file.io' => 'An issue occurred while writing to a file.',

    // -- LDAP --
    // InvalidArgumentExceptions
    'invalid.LDAP.query.field' => 'LDAP query field is invalid.',
    'invalid.LDAP.criteria' => 'LDAP criteria is invalid.',
    'invalid.LDAP.return.field' => 'LDAP return field is invalid.',

    // RuntimeExceptions
    'runtime.LDAP.Protocol' => 'LDAP Protocol version could not be set.',
    'runtime.LDAP.certificate' => 'LDAP certificate could not be set.',
    'runtime.LDAP.certificate.key' => 'LDAP certificate key could not be set.',
    'runtime.LDAP.connection.failed' => 'LDAP connection failed.',
    'runtime.LDAP.connection.tls' => 'LDAP TLS connection could not be started.',
    'runtime.LDAP.SASL.bind.failed' => 'LDAP SASL bind failed.',
    'runtime.LDAP.entries.fetch.failed' => 'Fetching of LDAP entries failed.',
];
