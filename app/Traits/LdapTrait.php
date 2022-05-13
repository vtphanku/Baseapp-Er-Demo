<?php
/**
 * Provides the LDAP helper functions.
 * @noinspection PhpUnused
 * @noinspection PhpComposerExtensionStubsInspection
 */

namespace App\Traits;

use InvalidArgumentException;
use RuntimeException;

use function App\Helpers\
{is_running_locally, fetch_developer_pid};

/**
 * Ldap Trait
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Traits
 * @copyright Virginia Tech, All Rights Reserved.
 */
trait LdapTrait
{
    // Use environment trait.
    use EnvironmentTrait;

    /**
     * Returns the PID that relates to the specified Hokie ID.
     * This method will return an empty string if the Hokie ID is not provided or if the Hokie ID is invalid.
     *
     * Note: This method will return the `cas.developer.pid` set in the `.env` file if the application is running
     * in a local development environment.
     *
     * @param string|int $hokie_id The Hokie ID.
     * @return string The PID.
     */
    protected function ldap_get_pid_from_hokie_id($hokie_id = ''): string
    {
        if (empty(intval($hokie_id)))
        {
            return '';
        }

        if ($this->is_running_locally())
        {
            return $this->fetch_developer_pid();
        }

        $out = $this->ldap_get_field_value('virginiatechid', 'uupid', $hokie_id);

        if (!isset($out[0]))
        {
            return '';
        }

        return $out[0];
    } // End ldap_get_pid_from_hokie_id

    /**
     * Returns the Hokie ID for the specified VT PID.
     * This method will return a zero value of the VT PID is not provided or is not a valid VT Hokie ID number.
     *
     * Note: This method will return an ID of 0 if the application is running on a local development environment.
     *
     * @param string $pid The PID of the person in which to return the Hokie ID.
     * @return int The Hokie ID of the person.
     */
    public function ldap_get_hokie_id_from_pid(string $pid = ''): int
    {
        if (empty($pid) || $this->is_running_locally())
        {
            return 0;
        }

        $out = $this->ldap_get_field_value('uupid', 'virginiatechid', $pid);

        if (!isset($out[0]))
        {
            return 0;
        }

        return intval($out[0]);
    } // End ldap_get_hokie_id_from_pid

    /**
     * Executes an LDAP/ED-ID query based on the query field and criteria specified.
     *
     * See the `README` file for more information pertaining to the setup of the LDAP certificate and key.
     *
     * @param string $query_field The field in which to search for the criteria.
     * @param string $criteria The criteria to search for.
     * @return array The fetched LDAP entries.
     * @throws InvalidArgumentException If the query field is invalid.
     * @throws InvalidArgumentException If the criteria is invalid.
     * @throws RuntimeException If the LDAP protocol version could not be set.
     * @throws RuntimeException If the LDAP TLS certificate could not be set.
     * @throws RuntimeException If the LDAP TLS certificate key could not be set.
     * @throws RuntimeException If the LDAP connection failed.
     * @throws RuntimeException If the LDAP TLS connection could not be started.
     * @throws RuntimeException If the LDAP SASL bind failed.
     * @throws RuntimeException If the fetching of the LDAP entries failed.
     */
    protected function ldap_get_person_entries(string $query_field = '', string $criteria = ''): array
    {
        // Trimming arguments.
        $query_field = strtolower(trim($query_field));
        $criteria = trim($criteria);

        // Checking base cases.
        if (empty($query_field))
        {
            throw new InvalidArgumentException(lang('exception.invalid.LDAP.query.field'),
                INVALID_ARGUMENT_EXCEPTION);
        }

        if (empty($criteria))
        {
            throw new InvalidArgumentException(lang('exception.invalid.LDAP.criteria'),
                INVALID_ARGUMENT_EXCEPTION);
        }

        // Is the application being executed on a local development environment?
        if ($this->is_running_locally())
        {
            // Return an empty array as the application is being executed on a local development environment.
            return [];
        }

        // Defines the URL for the LDAP service.
        $host = 'ldap://id.directory.vt.edu';
        // Setting the base DN for the LDAP query.
        $baseDn = 'ou=People,dc=vt,dc=edu';

        // -------------------------------------------------------------------
        // NOTE: Regardless of what the PHP documentation indicates for the use
        // of `ldap_set_option` methods the usage below is correct for PHP 7+.
        // -------------------------------------------------------------------

        // Setting the LDAP protocol version.
        // The LDAP protocol version is currently 3.
        if (!ldap_set_option(NULL, LDAP_OPT_PROTOCOL_VERSION, 3))
        {
            throw new RuntimeException(lang('exception.runtime.LDAP.Protocol'), RUNTIME_EXCEPTION);
        }

        // Setting the LDAP certificate.
        // The references to the LDAP certificate are stored within the vtnotify.conf apache configuration file
        // located at: /etc/httpd/conf.d/vtnotify.conf.
        if (!ldap_set_option(NULL, LDAP_OPT_X_TLS_CERTFILE, $_SERVER['LDAPTLS_CERT']))
        {
            throw new RuntimeException(lang('exception.runtime.LDAP.certificate'), RUNTIME_EXCEPTION);
        }

        // Setting the LDAP certificate key.
        // The references to the LDAP certificate key are stored within the vtnotify.conf apache configuration file
        // located at: /etc/httpd/conf.d/vtnotify.conf.
        if (!ldap_set_option(NULL, LDAP_OPT_X_TLS_KEYFILE, $_SERVER['LDAPTLS_KEY']))
        {
            throw new RuntimeException(lang('exception.runtime.LDAP.certificate.key'), RUNTIME_EXCEPTION);
        }

        // Establishing the connection to the ED-ID/LDAP service.
        $ldap = ldap_connect($host);

        // Did the LDAP connection fail?
        if (!$ldap)
        {
            // Connecting to the server failed.
            throw new RuntimeException(lang('exception.runtime.LDAP.connection.failed'), RUNTIME_EXCEPTION);
        }

        // Starting the TLS protocol.
        if (!ldap_start_tls($ldap))
        {
            // Starting the TLS connection failed.
            throw new RuntimeException(lang('exception.runtime.LDAP.connection.tls'), RUNTIME_EXCEPTION);
        }

        // Executing the SASL bind to the LDAP server.
        // It is worth noting that the `EXTERNAL` SASL authentication mechanism will not be a valid option until
        // the LDAP connection has been switched to TLS successfully.
        if (!ldap_sasl_bind($ldap, NULL, "", "EXTERNAL"))
        {
            // The SASL bind to the LDAP server failed.
            throw new RuntimeException(lang('exception.runtime.LDAP.SASL.bind.failed'), RUNTIME_EXCEPTION);
        }

        // Executing the LDAP search.
        /** @noinspection PhpUnnecessaryCurlyVarSyntaxInspection */
        $result = @ldap_search($ldap, $baseDn, "{$query_field}={$criteria}");

        // Did the LDAP search return any information?
        if ($result === FALSE)
        {
            return [];
        }

        // Getting the entries fetched from LDAP.
        $entries = ldap_get_entries($ldap, $result);

        // Where the entries fetched successfully?
        if ($entries === FALSE)
        {
            // An error occurred.
            // Freeing the results.
            ldap_free_result($result);
            // Closing the connection.
            ldap_close($ldap);

            // Throwing a runtime exception.
            throw new RuntimeException(lang('exception.runtime.LDAP.entries.fetch.failed'),
                RUNTIME_EXCEPTION);
        }

        // Releasing the results.
        ldap_free_result($result);
        // Closing
        ldap_close($ldap);

        return $entries;
    } // End ldap_get_person_entries

    /**
     * Executes an LDAP/ED-ID search based on the criteria applied to the specified criteria.
     * @param string $query_field The field that the criteria should be applied upon to identify the correct person.
     * @param string $return_field The field within the LDAP results to return.
     * @param string $criteria The criteria that should be applied to the query field.
     * @return mixed|string The result from the LDAP/ED-ID search.
     * @throws InvalidArgumentException If the query field is invalid.
     * @throws InvalidArgumentException If the return field is invalid.
     * @throws InvalidArgumentException If the criteria is invalid.
     * @uses ldap_get_person_entries() To fetch the entries from LDAP.
     */
    function ldap_get_field_value(string $query_field = '', string $return_field = '', string $criteria = '')
    {
        // Trimming arguments.
        $query_field = strtolower(trim($query_field));
        $return_field = trim($return_field);
        $criteria = trim($criteria);

        // Checking base cases.
        if (empty($query_field))
        {
            throw new InvalidArgumentException(lang('exception.invalid.LDAP.query.field'),
                INVALID_ARGUMENT_EXCEPTION);
        }

        if (empty($return_field))
        {
            throw new InvalidArgumentException(lang('exception.invalid.LDAP.return.field'),
                INVALID_ARGUMENT_EXCEPTION);
        }

        if (empty($criteria))
        {
            throw new InvalidArgumentException(lang('exception.invalid.LDAP.criteria'),
                INVALID_ARGUMENT_EXCEPTION);
        }

        $entries = $this->ldap_get_person_entries($query_field, $criteria);

        // Setting out going value.
        $out = '';
        $found = FALSE;

        // Iterating through the entries for the person.
        for ($i = 0; $i < $entries["count"]; $i++)
        {
            for ($j = 0; $j < $entries[$i]["count"]; $j++)
            {
                $attribute = $entries[$i][$j];

                // Does the requested return field equal the attribute?
                if ($return_field === $attribute)
                {
                    // The request return field does equal the attribute.
                    // Transfer the value of the return field to the out going
                    // variable.
                    $out = $entries[$i][$attribute];

                    // Set the found flag for short-circuiting the
                    // search loops.
                    $found = TRUE;

                    // Breaking the loop because the attribute has been found.
                    break;
                }
            }

            // Was the requested return field found?
            if ($found)
            {
                // The requested return field was found.
                // Breaking the loop as the field was found.
                break;
            }
        }

        // Checking for existence of, and removing, the count index within
        // the outgoing variable.
        if (isset($out['count']))
        {
            unset($out['count']);
        }

        return $out;
    } // End ldap_get_field_value
} // End LdapTrait

/* Do not include closing PHP tag. */
