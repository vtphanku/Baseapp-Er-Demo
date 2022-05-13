<?php
/**
 * CAS Trait
 */

namespace App\Traits;

use CodeIgniter\HTTP\RequestInterface;
use phpCAS;

/**
 * Provides functionality for handling phpCAS authentication.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Traits
 * @copyright Virginia Tech, All Rights Reserved.
 */
trait CasTrait
{
    // Using the log trait.
    use LogTrait;

    // Using the environment trait.
    use EnvironmentTrait;

    /**
     * CAS authentication server/URL
     * @var string
     */
    private string $cas_host = 'login.vt.edu';

    /**
     * CAS authentication port.
     * @var integer
     */
    private int $cas_port = 443;

    /**
     * CAS authentication context
     * @var string
     */
    private string $cas_context = '/profile/cas';

    /**
     * @var bool
     */
    private bool $cas_verbose = FALSE;

    /**
     * @var bool
     */
    private bool $cas_validate_cas_server = FALSE;

    /**
     * Initializes the CAS client.
     * @return void
     */
    private function _initializeCas() {

        $this->_log_message("Initializing CAS.");

        if (phpCAS::isInitialized()) {
            return;
        }

        if (!empty($this->cas_log_uri))
        {
            phpCAS::setLogger($this->cas_log_uri);
            $this->_log_message("PHP CAS Log file set to {URI}",
                LOG_LEVEL_DEBUG,
                ['URI' => $this->cas_log_uri]
            );
        }

        if ($this->cas_verbose)
        {
            //Enable verbose error messages. Disable in production!
            phpCAS::setVerbose($this->cas_verbose);
            $this->_log_message("PHP CAS set to verbose mode.");
        }

        // initialize phpCAS
        phpCAS::client(SAML_VERSION_1_1, $this->cas_host, $this->cas_port, $this->cas_context);
        $this->_log_message("PHP CAS client initialized.");

        $this->_log_message("Setting CAS Client to not to validate the identify provider server.");

        if ($this->cas_validate_cas_server)
        {
            $this->_log_message("Setting CAS Client to validate the CAS login server.");
        }
        else
        {
            phpCAS::setNoCasServerValidation();
            $this->_log_message("Setting CAS Client to not validate the CAS login server.");
        }
    } // End _initialize_cas

    /**
     * Authenticates the current user against VT CAS.
     * @param RequestInterface $request The request interface.
     * @param array|null $arguments The arguments passed with the request.
     * @return string The VT PID of the authenticated user.
     * @noinspection PhpUnusedParameterInspection
     */
    private function _authenticateUser(RequestInterface $request, ?array $arguments = NULL): string
    {
        $this->_log_message("Attempting to authenticate the user.");

        // Setting initial return value.
        $pid = '';

        // Checking for cli request.
        if (is_cli())
        {
            $this->_log_message("The request was executed by CLI.");
            $this->_log_message("Returning request object. Nothing to do.");
            return $pid;
        }

        $this->_log_message(
            "Checking to see if the application is running in a local development environment.");

        if ($this->is_running_locally())
        {
            $this->_log_message('Environment: {env}',
                LOG_LEVEL_DEBUG,
                ['env' => env('CI_ENVIRONMENT', 'development')]
            );

            $this->_log_message('Is running locally: {local}',
                LOG_LEVEL_INFO,
                [
                    'local' => (strpos(env('app.baseURL', ""), 'localhost') !== FALSE
                        ? 'TRUE' : 'FALSE')
                ]
            );

            $this->_log_message("The application is running in a local development environment.");

            $pid = $this->fetch_developer_pid();

            $this->_log_message('Returning set pid in request: {pid}',
                LOG_LEVEL_INFO,
                ['pid' => $pid]
            );

            return $pid;
        }

        $this->_initializeCas();

        $this->_log_message("Force authenticating user.");
        phpCAS::forceAuthentication();
        $this->_log_message("Force authentication successful.");

        $pid =  phpCAS::getUser();

        $this->_log_message(
            'Set user {pid} fetched from CAS into the app_user property in the request object.',
            LOG_LEVEL_DEBUG,
            ['pid' => $pid]
        );

        return $pid;
    } // End _authenticate_user

    /**
     * Returns true if the current user is authenticated with CAS or if the application is running locally.
     * @param RequestInterface $request The request interface.
     * @param array|null $arguments The arguments passed with the request.
     * @return bool True if the current user is authenticated with CAS or if the application is running locally.
     * @noinspection PhpUnusedParameterInspection
     */
    private function _isAuthenticated(RequestInterface $request, ?array $arguments = NULL): bool
    {
        // Checking for the application running in a local development environment.
        if ($this->is_running_locally())
        {
            return TRUE;
        }

        $this->_initializeCas();
        return phpCAS::isAuthenticated();
    } // End _is_authenticated

    /**
     * Returns the attributes for the current authenticated user or false
     *
     * Returns `FALSE` if, and only if, there is no user.
     *
     * @return array    The user attributes or false
     */
    private function _getUserCasAttributes(): array
    {
        // Is the application running in a local development machine?
        if ($this->is_running_locally())
        {
            // Return an empty array as CAS is disabled.
            return [
                "accountState" => "ACTIVE",
                "suppressDisplay" => "FALSE",
                "eduPersonAffiliation" => [
                    "member",
                    "staff",
                    "employee",
                ],
                "passwordExpirationDate" => "",
                "uupid" => "",
                "virginiaTechAffiliation" => [
                    "VT-EMPLOYEE",
                    "VT-STAFF",
                    "VT-ACTIVE-MEMBER",
                    "VT-EMPLOYEE-STATE",
                ],
                "authId" => "",
                "udcIdentifier" => "",
                "eduPersonAssurance" => [],
                "uid" => "",
                "eduPersonPrimaryAffiliation" => "affiliate",
                "UDC_IDENTIFIER" => "",
                "eduPersonTargetedID" => "",
                "passwordState" => "ACTIVE",
                "groupMembershipUugid" => [],
                "eduPersonPrincipalName" => "",
                "personType" => "Virginia Tech",
                "groupMembership" => [],
                "opaqueIDSeed" => "",
            ];
        }

        if (phpCAS::isAuthenticated())
        {
            return phpCAS::getAttributes();
        }

        return [];
    } // End get_user_attributes
} // End application_log
/* Do not include closing PHP tag. */
