------------------------------------------------------------
Users auto disable feature
------------------------------------------------------------

###### DV: @version 1.7.1_218_d620fe0_2024-06-21_14:22:16
### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

The users auto disable feature has been added to CIDSAF since version 2.11.0.

## Overview 
The users auto disable feature is a feature that will automatically disable a user account if the user has not 
logged in for the specified amount of time defines in the `AutoUserDisable` configurations file.
 
The users auto disable features are managed and executed via spark commands that are embedded within CIDSAF.

The users auto disable feature will also, if the configurations are set, send out early warning 
notification, via email, to users that are about to be disabled.

The users auto disable feature performs the following actions in the order specified below:

1) Checks to see if the auto disable feature is enabled. The process stops if the feature is disabled.
2) The early warning tracking record will be created if it does not exist.
3) The re-enabled grace period is calculated for determining when a re-enabled user account should be disabled 
    again after being re-enabled.
4) The current user counts found within the database are reported to the logs of the application. 
5) User accounts, if the configurations are set to process no logins, that have no logins recorded are processed 
    and are disabled if they are past the calculated no login date.
6) User accounts, if the configurations are set to process last logins, that have been logged into are processed 
    and are disabled if they are past the calculated last login date.
7) The early warning notifications are sent, if the configurations are set to send early warning notifications 
    and the `$earlyWarningReportOnly` is set to `false`.
8) The early warning tracking record is updated with the user's ID and the date that the early warning 
    notification was sent.

## User auto disable setup

No setup should be required for the auto disable feature to work.
The feature will automatically create a new record within the application configurations table within the database
with the key that is specified within the `AutoUserDisable` configurations file.   
The default key is `user.auto.disable.early.warning.tracking`.

The application configurations table has been leveraged to keep track of which users have received early warning 
notifications. This is to prevent users from receiving multiple early warning notifications.

The record within the application configurations will contain a stringified JSON array that will contain JSON objects
that will contain the user's ID and the date that the early warning notification was sent.

Example of an early warning tracking JSON object.
```JSON
{
  "id": 1, 
  "created": "2024-06-21 09:10:07"
} 
```
The ID is the user's ID and the created date is the date that the early warning notification was sent.

The early warning tracking JSON object will be automatically removed when under the following conditions:

- The user logs in. 
- The user account is deleted. 
- The user account is re-enabled.

The early warning tracking can be fully reset by using the spark command `users:reset-early-warnings`.

Note: The early warning tracking record will be automatically re-created if the record is deleted from the 
application configurations table. Take note that the ID number for the record will update if the record is deleted.

## User auto disable configurations

The configurations for the user auto disable feature is located in:

    - CIDSAF: `app/Config/AutoUserDisable.php`
    - BaseApp: `CIDSAF/app/Config/AutoUserDisable.php`

### Configuration options

The following configurations located within the `AutoUserDisable.php` file are described below. 
Copy the `AutoUserDisable.php` file from the CIDSAF layer to the app layer if the application that is using CIDSAF 
as a submodule needs to have different settings than the defaults defined within CIDSAF. 

* `$autoUserManagement`: Determines if the auto disable service is active. The entire auto-disable feature can be 
    turned off by setting this to `false`.
* `$sendEarlyWarningNotifications`:  Determines if the auto disable service will send early warning notifications to 
    users for accounts that are about to be disabled.
* `$earlyWarningReportOnly`: Setting for testing/debugging the user auto disable feature without sending emails 
    to users. This setting should not be used in production if it can be avoided. 
    This setting is for testing purposes only.
* `$processNoLoginAccounts`: Determines if the auto disable service will disable no login accounts by the no login 
    date interval.
* `$processLastLoginAccounts`: Determines if the auto disable service will disable last login accounts by the last 
    login date interval.
* `$updatedByUsername`: Denotes the username that will be used on the `updated_by` fields in the users table when 
    the user is disabled by the auto disable feature. This is also the same username that will be used in 
    the application configurations table for the early warning tracking JSON array.
* `$appConfigsEarlyWarningTrackingKey`: Denotes the application configurations key that will be used to store the 
    early warning tracking JSON array. This key is used to store the early warning tracking JSON array in the 
    application configurations table.
* `$appConfigLabel`: Denotes the label that will be used in the application configurations table for the 
    early warning tracking JSON array. This label is used to store the early warning tracking JSON array in the 
    application configurations table. 
* `$appConfigComment`: Denotes the comment that will be used in the application configurations table for the 
    early warning tracking JSON array. This comment is used to store the early warning tracking JSON array in the 
    application configurations table.
* `$earlyWarningPeriod`: Denotes the amount of time before an account will be disabled that a warning email should be sent. 
    This configuration cannot be larger than `$noLoginDateInterval` or `$lastLoginDateInterval`.
* `$reEnabledGracePeriod`: Defines the period of time that can pass before a user account is disabled again after enabling.
* `$noLoginDateInterval`: Defines the time interval that needs to pass before an account that has never been logged 
    into becomes disabled. 
* `$lastLoginDateInterval`: Defines the time interval that needs to pass before on a users last login before 
    becoming disabled.

### Cron bash script

The spark `users:auto-disable` command can be executed manually but the feature is designed to be run via a cron job.
A bash script has been created for the purpose of being executed via a crontab job on the server. 
The `AutoUserDisable.sh` bash script is located at `cron/AutoUserDisable.sh`. 

The `AutoUserDisable.sh` bash script is designed to run the `users:auto-disable` spark command on all the web 
applications that are located in the `WEB_APPS_DIRECTORY` directory specified within the script.

The `AutoUserDisable.sh` bash script should be copied to the root directory of the server. 
The script should be executed via a cron job that is set to run at the desired time.
There is only need for one cron task and script to be established per server. 


[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>
