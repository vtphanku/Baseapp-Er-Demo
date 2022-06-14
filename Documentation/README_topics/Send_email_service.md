------------------------------------------------------------
Sending email via email service
------------------------------------------------------------

###### DV: @version 1.0.0_048_0fa6bb2_2022-06-14_08:18:46

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

The SAIT email service (SAEmail) in this application provides an easy method for templating VT branded emails.
The email service by default provides the email look and feel using the `Views\emails\base_email` view as the
master template.

##### SAEmail usage

The email configuration within the `App\Config` directory should be modified for the purpose of the application.
The bare minimum of properties that should be reviewed and modified per application within the `App\Config\Email`
configuration class are:

- `fromEmail`: The address in which the email will appear to have originated from.
- `fromName`: The name that relates to the from email address.

**Note:** The configurations within the instantiated email configuration class will be overridden by the values of the
following keys if present within the `application_configuration` table.

- `email.testing.mode`
- `email.testing.mode.recipients`
- `email.from.address`
- `email.from.name`
- `email.reply.to.address`
- `email.reply.to.name`
- `email.template.default`

The SAIT logo is added by default by this service even after removing attachments.
The email service does allow for an alternative master template to be used by calling `setTemplate` on
the instantiated `SAEmail` service.

Use the following steps as an example of how to use the SAEmail service to send an email.

###### QuickSend usage
The SAEmail service provides a method for quick sending of emails.

1) Initialize an instance of the `SAEmail` service. Note: The constructor of the SAEmail service will default to
   the `App\Config\Email` configuration class unless an instantiated `App\Config\Email` configuration object is
   provided as an argument to the constructor. As noted above the SAEmail service will still override any settings
   presented in the configuration object if any of the above keys are found within the `application_configurations`
   table.

```php
// Normal instantiation of the SAEmail service example.
$emailer = \Config\Services::SAEmail();

// Providing an alternative configuration object example.
$emailConfiguration = new App\Config\Email();
$emailer = \Config\Services::SAEmail($emailConfiguration);
```

2) Execute the sending of the email by calling the `quickSend` method in the SAEmail service. 

```php
if ($emailer->quickSend("phanku@vt.edu", "The subject", "The email content.")) {
    print "The email sent!";
} else {
    print "The email did not send!";
}
```

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>