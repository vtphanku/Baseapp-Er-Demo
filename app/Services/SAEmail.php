<?php
/**
 * SAEmail service
 */

namespace App\Services;

use App\Models\ApplicationConfigurations;
use App\Traits\LogTrait;
use CodeIgniter\Email\Email;

/**
 * Provides the default email service for SA application.
 * This class is made available via Config/Services.php in a public static function.
 * Use this service as follows: $emailer = \Config\Services::SAEmail() to get method hinting
 * Alternatively you can call: $emailer = service('SAEmail') but will not show available methods etc.
 * Email configurations are loaded in from the Application Configurations database table.
 *
 * @author Matthew Martin <matthewmartin@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Services
 * @copyright Virginia Tech, All Rights Reserved.
 * @property $request The object that represents the current request.
 */
class SAEmail extends Email
{
    // Using the logging trait.
    use LogTrait;

    //Default template used for sending emails.
    private string $defaultTemplate = "email/base_email";
    //If alternate template exists use it instead.
    private ?string $alternateTemplate = NULL;
    //logo cid to be inserted into the template of each email.
    private string $currentlyAttachedLogo;
    //Is testing mode on? If so divert all emails to $testingRecipient.
    private bool $testingMode = FALSE;
    //Who to send emails to if testing mode is on.
    private ?string $testingRecipient = NULL;

    //Outgoing emails are coming from here.
    private string $fromEmailAddress = 'sait@vt.edu';
    //Outgoing emails are titled as coming from here.
    private string $fromEmailName = 'Student Affairs IT';
    //Outgoing email's reply to address.
    private ?string $replyTo = NULL;
    //Outgoing email's reply to Name.
    private ?string $replyName = NULL;
    //Options data to be added to template.
    private ?array $options = [];

    /**
     * Takes in a view path to use as the template for emails.
     * @param string $alternateTemplateViewName name of the email view to use for the emails
     */
    public function setTemplate(string $alternateTemplateViewName = "email/base_email")
    {
        $this->alternateTemplate = $alternateTemplateViewName;
    } //setTemplate

    /**
     * Add the DSA logo in the constructor and not in the email preparation to prevent duplicating it as an attachment.
     * @param array|\Config\Email|null $config
     */
    public function __construct($config = NULL)
    {
        parent::__construct($config);
        //Clear will wipe settings, load up configurations, and add default logo.
        $this->clear(TRUE);
        $this->_log_message('__construct finished.');
    } //__construct


    /**
     * Loads configurations for SAEmail from application settings.
     */
    private function loadSAEmailConfigs()
    {
        //$allowedConfig values must match application configuration 'keys' to have values applied to this Email.
        $allowedConfig = [
            'testingMode' => 'email.testing.mode',
            'testingRecipient' => 'email.testing.mode.recipients',
            'fromEmailAddress' => 'email.from.address',
            'fromEmailName' => 'email.from.name',
            'replyTo' => 'email.reply.to.address',
            'replyName' => 'email.reply.to.name',
            'defaultTemplate' => 'email.template.default'
        ];

        $appSettings = new ApplicationConfigurations();
        $results = $appSettings->findAll();

        foreach ($allowedConfig as $key => $value)
        {
            foreach ($results as $setting)
            {
                //If the key in the database matched any value for the allowed configs.
                if ($setting->key === $value)
                {
                    //Set the variable to the value listed for the setting in the db.
                    $this->_log_message($key . ':' . $this->{$key} . ' set to ' . $setting->value);
                    $this->{$key} = $setting->value;
                }
            }
        }
        //Apply the newly set configurations to the parent Email object.
        $this->setFrom($this->fromEmailAddress, $this->fromEmailName);
        $this->setReplyTo($this->replyTo, $this->replyName);
        $this->setTemplate($this->defaultTemplate);

        $this->_log_message('SAEmail Configurations Loaded and Set.');
        //Write in logs if testing mode is enabled.
        if ($this->testingMode === TRUE)
        {
            $this->_log_message('Email Testing Mode is ON. ALL emails will be redirected to '
                . $this->testingRecipient);
        }
    } //loadSAEmailConfigs

    /**
     * Adds the DSA logo, sets the cid to the global variable for access by the sendmail function.
     */
    private function addDSALogo(): void
    {
        $this->replaceLogo(SAIT_LOGO);
        $this->_log_message('DSA Logo attached');
    } //addDSALogo


    /**
     * Takes in a string filepath and attaches replacing the currently set logo.
     * @param string $filepath uri for the desired logo
     */
    public function replaceLogo(string $filepath): void
    {
        $this->attach($filepath);
        // Fetching the CID for the VT logo.
        $this->currentlyAttachedLogo = $this->setAttachmentCID($filepath);
        $this->_log_message('Logo attached: ' . $filepath);
    }//addLogo

    /**
     * Overrides the default setMessage function of the Email service.
     * Takes in an email body and templates it with any options' data that needs to be sent.
     * @param string $body
     * @return void
     */
    public function setMessage($body)
    {
        $defaultOptions = ['content' => $body, 'logo_cid' => $this->currentlyAttachedLogo];

        //If additional options have been set previously, append them to be used in the template.
        //Ex: Alternate template being used needs additional variables to be provided, pass them in with options
        if (!empty($this->options))
        {
            $defaultOptions = array_merge($defaultOptions, $this->options);
        }

        // Using a custom template
        // Check if alternate email template has been set, otherwise use default.
        if ($this->alternateTemplate !== NULL && isset($this->alternateTemplate))
        {
            $template = view($this->alternateTemplate, $defaultOptions);
        }
        else
        {
            $template = view($this->defaultTemplate, $defaultOptions);
        }

        parent::setMessage($template);
    }//setMessage

    /**
     * Overrides default send function, just to log and append our own clear() call.
     * @param bool $autoClear
     * @return bool
     */
    public function send($autoClear = TRUE): bool
    {
        //Always call send(false) because parent will call redundant clear() otherwise
        if (parent::send(FALSE))
        {
            $this->_log_message("Email successfully sent");
            //Call our clear, always remove attachments
            if ($autoClear)
            {
                $this->clear(TRUE);
            }
            return TRUE;
        }
        else
        {
            $this->_log_message("Email unsuccessful", LOG_LEVEL_ERROR);
            if ($autoClear)
            {
                $this->clear(TRUE);
            }
            return FALSE;
        }
    }//send

    /**
     * Extension of the sendMail function, allows for the common configurations as parameters.
     * @param $to
     * @param string $subject
     * @param string $content
     * @param array|null $templateData
     * @param bool $resetMailer
     */
    public function sendExtended(
        $to,
        string $subject,
        string $content,
        array $templateData = NULL,
        bool $resetMailer = TRUE
    ) {
        $this->setTo($to);
        $this->setSubject($subject);
        $this->setMessageWithData($content, $templateData);
        $this->send($resetMailer);
    }//sendExtended

    /**
     * Set message with an additional parameter to add data for the template.
     * @param $content
     * @param $options
     */
    public function setMessageWithData($content, $options)
    {
        $this->options = $options;
        $this->setMessage($content);
    }//setMessageWithData

    /**
     * Overrides the default Email Service Clear function and re-adds the DSA logo, and resets email application configurations.
     * @return void
     */
    public function clear($clearAttachments = FALSE)
    {
        parent::clear($clearAttachments);
        //Now clear local settings.
        $this->loadSAEmailConfigs();
        //And those not reset by above call.
        $this->alternateTemplate = NULL;
        $this->options = [];
        $this->addDSALogo();
    }//clear

} //SAEmail

/* Do not include closing PHP tag. */
