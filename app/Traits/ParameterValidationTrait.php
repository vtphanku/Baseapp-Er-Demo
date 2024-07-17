<?php
/**
 * ParameterValidationTrait
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 * @noinspection DuplicatedCode
 */

namespace App\Traits;

use DateTime;
use InvalidArgumentException;

/**
 * Provides a set of functions to validate common parameters.
 * @version 1.7.1_217_2624bb1_2024-06-06_13:08:01
 * @package App\Traits
 * @copyright Virginia Tech, All Rights Reserved.
 */
trait ParameterValidationTrait
{
    // Use the environment trait.
    use EnvironmentTrait;

    /**
     * Returns true if, and only if, the specified ID is an integer above 1.
     * @param  string|int  $id  The specified ID.
     * @return bool True if the specified ID is an integer above 1.
     */
    protected function is_valid_id($id = ''): bool
    {
        return (intval($id) == $id && intval($id) >= DATABASE_MINIMUM_RECORD_ID);
    } // End is_valid_id

    /**
     * Returns true if, and only if, the specified parameter is a non-empty array.
     * @param  mixed  $array  The parameter to check.
     * @return bool True if the specified parameter is a non-empty array.
     */
    protected function is_valid_array($array = null): bool
    {
        return (is_array($array) && !empty($array));
    } // End is_valid_string

    /**
     * Returns true if, and only if, the specified PID is a valid VT PID.
     * @param string $pid The PID to validate.
     * @return bool True if the specified PID is a valid VT PID.
     * @noinspection PhpComposerExtensionStubsInspection
     */
    protected function is_valid_pid(string $pid = ''): bool
    {
        // Is the application running in a local development environment.
        if ($this->is_running_locally()) {
            return $this->is_valid_string($pid);
        }

        // Is the application running in a local development environment using a self-signed cert?
        if (!function_exists('ldap_connect')) {
            return $this->is_valid_string($pid);
        }

        if (!$this->is_valid_string($pid)) {
            return false;
        }

        //Information needed by the auth process.  Do not edit this unless
        //  directed to.
        $host = 'ldaps://login.directory.vt.edu';
        $base_dn = 'ou=people,dc=vt,dc=edu';

        // Returns an LDAP\Connection instance when the provided LDAP URI seems plausible. It's a syntactic check of
        // the provided parameter but the server(s) will not be contacted! If the syntactic check fails it returns
        // false. ldap_connect() will otherwise return an LDAP\Connection instance as it does not actually connect
        // but just initializes the connecting parameters. The actual connect happens with the next calls to ldap_*
        // functions, usually with ldap_bind().
        // Source: https://www.php.net/manual/en/function.ldap-connect.php
        $ldap = ldap_connect($host);

        // This function call will trigger the server to connect to the LDAP server.
        ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);

        // for PHP 8.0 and higher, ldap_search returns an LDAP\Result instance now; previously, a resource was returned.
        // therefore, we need to check the PHP version to handle the search result accordingly.
        // ldap_start_tls is now deprecated, hence removed.

        if (!$ldap) {
            $this->logMessage("LDAP connection failed.", LOG_LEVEL_EMERGENCY);
            return false;
        }

        // Fetching the results of searching for the specified PID.
        $result = @ldap_search($ldap, $base_dn, 'uupid=' . $pid, array('dn'));

        // Did the LDAP search fail?
        // The LDAP search method will return a false if the search fails.
        // Source: https://www.php.net/manual/en/function.ldap-search.php
        if (!$result) {
            // The LDAP search failed.
            $this->logMessage("LDAP search for $pid failed.", LOG_LEVEL_EMERGENCY);
            return false;
        }

        // Fetching the entries for the person from LDAP.
        // The LDAP get entries method will return a false if the entries fetch fails.
        // Source: https://www.php.net/manual/en/function.ldap-get-entries.php
        $entries = ldap_get_entries($ldap, $result);

        // Did the LDAP get entries fail?
        if (!$entries) {
            // The LDAP get entries failed.
            $this->logMessage("LDAP fetch for entries for $pid failed.", LOG_LEVEL_EMERGENCY);
            return false;
        }

        // Did the LDAP get entries method call return any records?
        // The LDAP entries should be an array with an index of `count` that is always present.
        // The LDAP entries will return a count of zero when it cannot find entries for the PID specified.
        if ($entries['count'] === 0) {
            $this->logMessage("No LDAP entries found for $pid.", LOG_LEVEL_INFO);
            return false;
        }

        // Returning true as the PID should be a valid PID.
        return true;
    } // End is_valid_pid

    /**
     * Returns true if, and only if, the specified parameter is a non-empty string.
     * @param  mixed  $string  The string to validate.
     * @return bool True if the specified parameter is a non-empty string.
     */
    protected function is_valid_string($string = null): bool
    {
        return (is_string($string) && !empty($string));
    } // End is_valid_array

    /**
     * Returns true if, and only if, the specified email address is properly formatted.
     * @param  string  $email  The email address to validate.
     * @return bool Returns TRUE if the email is valid.
     */
    protected function is_valid_email(string $email = ''): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    } // End is_valid_pid

    /**
     * Returns true if, and only if, the specified string is a valid MySQL date time string.
     * Expected date time format:
     *      Y-m-d H:i:s
     * @param  string  $date_time  The date time string to test.
     * @return bool True if the specified string is a valid MySQL date time string.
     * @noinspection PhpUnused
     */
    protected function is_valid_mysql_date_Time(string $date_time = ''): bool
    {
        $date_parts = explode(' ', $date_time);

        return $this->is_valid_mysql_date($date_parts[0]) && $this->is_valid_mysql_time($date_parts[1]);
    } // End is_valid_email

    /**
     * Returns true if and only if the specified date is in valid MySQL DATE format.
     * The format must match the PHP `DateTime` format of:
     *  Y-m-d
     *
     * @see https://www.php.net/manual/en/datetime.format.php
     * @param  string  $date  The date
     * @return bool True if valid
     */
    protected function is_valid_mysql_date(string $date = ''): bool
    {
        return isset($date) && !empty($date)
            && DateTime::createFromFormat('Y-m-d', $date) != false;
    } // End is_valid_year

    /**
     * Returns true if, and only if, the specified time is in a valid MySQL TIME format.
     * The format must match the PHP `DateTime` format of:
     *  H:i:s
     *
     * @see https://www.php.net/manual/en/datetime.format.php
     * @param  string  $time
     * @return bool
     */
    protected function is_valid_mysql_time(string $time = ''): bool
    {
        return isset($time) && !empty($time)
            && DateTime::createFromFormat('H:i:s', $time) != false;
    } // End is_valid_month

    /**
     * Returns true if, and only if, the specified US date is valid.
     * @param  string  $date  The US date.
     * @return bool True if the specified date is valid.
     * @noinspection PhpUnused
     */
    protected function is_valid_us_date(string $date = ''): bool
    {
        if (!$this->is_valid_string($date)) {
            return false;
        }

        /** @noinspection PhpPointlessBooleanExpressionInConditionInspection */
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $date, $parts) == true) {
            if (!$this->is_valid_year($parts[3])
                || !$this->is_valid_month($parts[1])
                || !$this->is_valid_day($parts[2])) {
                return false;
            }

            return true;
        }

        return false;
    } // End is_valid_day

    /**
     * Returns true if, and only if, the specified year is valid.
     *
     * A year is valid if:
     *    - `year` is a valid int.
     *  - `year` contains 4 digits.
     *
     * @param  string|int  $year  The year.
     * @return bool True if the specified year is a valid year.
     */
    protected function is_valid_year($year = 0): bool
    {
        if (!$this->is_valid_int($year)) {
            return false;
        }

        // The year is not valid if it does not have 4 digits.
        return strlen((string)$year) === REQUIRED_YEAR_CHARACTER_COUNT;
    } // End is_valid_mysql_date

    /**
     * Returns true if, and only if, the specified parameter is an integer.
     * @param  mixed  $int  The parameter to check.
     * @return bool True if the specified parameter is a valid integer.
     */
    protected function is_valid_int($int = null): bool
    {
        return (intval($int) == $int);
    } // End is_valid_mysql_time

    /**
     * Returns true if, and only if, the specified month is valid.
     *
     * A month is valid if:
     *    - `month` is a valid int.
     *    - `month` <= 12 and >= 1
     *
     * @param  string|int  $month  The month.
     * @return bool True if the specified month is a valid month.
     */
    protected function is_valid_month($month = 0): bool
    {
        if (!$this->is_valid_int($month)) {
            return false;
        }

        $month = intval($month);

        return ($month <= REQUIRED_MAX_MONTH_NUMBER && $month >= REQUIRED_MIN_MONTH_NUMBER);
    } // End is_valid_mysql_date_Time

    /**
     * Returns true if, and only if, the specified month is a valid day of the month.
     *
     * A day is valid if:
     *    - `day` is a valid int.
     *    - `day` >= 1 and <= 31
     *
     * @param  string|int  $day  The day.
     * @return bool True if the specified day is a valid day of the month.
     */
    protected function is_valid_day($day = 0): bool
    {
        if (!$this->is_valid_int($day)) {
            return false;
        }

        return ($day >= 1 && $day <= 31);
    } // End is_valid_iso_date

    /**
     * Returns the imperial date converted into ISO format.
     * @param  string  $date  The imperial date to convert.
     * @param  bool  $leading_zeros  Determines if there are leading zeros in the date.
     * @param  string  $delimiter  The delimiter used between date parts.
     * @return string The converted date or FALSE.
     * @throws InvalidArgumentException If the date is invalid.
     */
    protected function convert_imperial_date_to_ISO(
        string $date = '',
        bool $leading_zeros = true,
        string $delimiter = '/'
    ): string {
        $format = 'n_d_Y';

        if (!$leading_zeros) {
            $format = 'm_j_Y';
        }

        $format = str_replace('_', $delimiter, $format);

        $date = DateTime::createFromFormat($format, $date);

        if (!$date) {
            throw new InvalidArgumentException(
                lang('exception.invalid.data'),
                INVALID_ARGUMENT_EXCEPTION
            );
        }

        return $date->format('Y-m-d');
    } // End convert_date_US_to_ISO

    /**
     * Returns the provided valid US phone number formatted as wanted by the application.
     * @param  string  $number  The valid US phone number to be formatted.
     * @return string The formatted US phone number.
     * @throws InvalidArgumentException If the specified number is not a valid US phone number.
     */
    protected function format_US_phone_number(string $number = ''): string
    {
        if (!$this->is_valid_US_phone_number($number)) {
            throw new InvalidArgumentException(
                lang('exception.invalid.data'),
                INVALID_ARGUMENT_EXCEPTION
            );
        }

        /** @noinspection RegExpSimplifiable */
        $number = preg_replace('/[^\d]/', '', $number);

        // A US phone number contains only 10 digits.
        if (strlen($number) < 10 || strlen($number) > 10) {
            throw new InvalidArgumentException(
                lang('exception.invalid.data'),
                INVALID_ARGUMENT_EXCEPTION
            );
        }

        $area = substr($number, 0, 3);
        $part1 = substr($number, 3, 3);
        $part2 = substr($number, 6);
        return '('.$area.') '.$part1.'-'.$part2;
    } // End is_valid_US_phone_number

    /**
     * Returns true if, and only if, the specified number is a valid US phone number.
     * @param  string  $number  The phone number to validate.
     * @return bool Returns true if the specified number is a valid US phone number.
     */
    protected function is_valid_US_phone_number(string $number = ''): bool
    {
        if (!$this->is_valid_string($number)) {
            return false;
        }

        /** @noinspection RegExpSimplifiable */
        $number = preg_replace('/[^\d]/', '', $number);

        if (strlen($number) < 10 || strlen($number) > 10) {
            return false;
        }

        return true;
    } // End format_US_phone_number

    /**
     * Returns TRUE if, and only if, the specified Hokie ID is valid.
     * @param  int  $hokie_id  The Hokie ID to validate.
     * @return bool True if the specified Hokie ID is valid.
     */
    protected function is_valid_hokie_id(int $hokie_id = 0): bool
    {
        $hokie_id = trim($hokie_id);
        return preg_match('/^90[0-9]{7}$/', $hokie_id) === 1;
    } // End is_valid_hokie_id

    /**
     * Returns TRUE if, and only if, the specified zipcode is valid.
     * @param  string  $zipcode  The zipcode to validate.
     * @return bool True if the specified zip is valid.
     * @noinspection PhpUnused
     */
    protected function is_valid_zipcode(string $zipcode = '0'): bool
    {
        $valid = false;
        $zip = preg_replace("/\s/", "", $zipcode);
        // 5 - regular zipcode
        // 9 - zip+4, no dash
        // 10 - zip+4 w/dash
        if (strlen($zip) == 5) {
            $valid = preg_match("/\A\d{5}\Z/", $zip);
        } else {
            if (strlen($zip) == 9) {
                $valid = preg_match("/\A\d{9}\Z/", $zip);
            } else {
                if (strlen($zip) == 10) {
                    $valid = preg_match("/\A\d{5}-\d{4}\Z/", $zip);
                }
            }
        }

        return $valid;
    } // End is_valid_hokie_id
} // End parameter_validations

/* Do not include closing PHP tag. */
