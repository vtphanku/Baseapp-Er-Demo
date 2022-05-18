------------------------------------------------------------
Dot env files
------------------------------------------------------------

###### DV: @version 0.0.0.A_004_f8d30cc_2022-05-18_14:25:53

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

This documentation explains the parts of the env files.

NOTE: Dot env files must have CRLF line endings! The DotEnv package within the application will not be able to read the
env file if the line endings are incorrect.

An inactive and empty env file is provided within this project. The beginning env file is located at <project root>/env.

Below is the basic instructions and description of the minimum setting that must be set in an `.env` file if for some
reason you are not able to use the `./Setup.sh` setup script to generate the `.env` file.

###### Create the `.env` file.

1) Copy the `/env` file to a new file named `/.env`.

###### Minimum settings required.

All configurations within the `/env` file are commented out by default. The comment symbol in the env file is the hash
symbol. Remove the hash symbol in front of the configuration to activate the configuration.

- Environment
    - CI_ENVIRONMENT: This configuration determines the mode in which the application will run.
        - Modes that are allowed in this configuration are:
            - `production`: This mode will cause the application to suppress all errors and warnings. Exceptions should
              be still presented to an end user when they occur.
            - `development`: This mode will cause the application to show all errors and warnings.
            - `testing`: The mode is the same as the development mode but is here for configurations for unit testing.
    - app.baseURL: This configuration **must** always be set to the URL in which the application will be available. Base
      URLs **must** always end in a trailing slash.
        - Note: Below is examples of what a base URL could be set to.
            - MacOS local development: http://localhost:8888/baseapp/
            - Windows local development: http://localhost/baseapp/
            - Pre-production server: https://pprd-saapps.students.vt.edu/baseapp/
            - Production server: https://saapps.students.vt.edu/baseapp/
- Database
    - @see [CodeIgniter Database Configuration]
        - The following must be set if the application needs to use a database.
            - `database.default.hostname`: The URL to the database host. Generally is set to localhost.
            - `database.default.database`: The name of the database in which the application should use. Generally set
              to the name of the application.
            - `database.default.username`: The name of the user to authenticate with the database. Generally set to the
              name of the application.
            - `database.default.password`: The password for the database user.
- Cookie
    - @see [CodeIgniter Security Library Reference]
        - Note: All CSRFs and CAS authentication will not function correctly unless these settings are correct. If you
          are having troubles with either this is the first place you should look.
            - `cookie.path`: The directory in the URL in which the application will be served.
            - `cookie.domain`: The domain of the host that is serving the application. On local development it will
              be `localhost`. The cookie domain should be prefixed with a period when the application is being hosted on
              production or pre-production servers. Example: `.saapps.students.vt.edu`.
            - `cookie.secure`: Determines if the cookies will be set if there is no TLS connection. On local development
              this must be set to false. This setting should be set to true on production and pre-production servers.
            - `cookie.httponly`: Determines if JavaScript within the browser is allowed to access/modify/delete cookie
              data. In general this should always be true.
- Application
    - Note: this is only for local development.
        - `cas.developer.pid`: The VT PID to emulate when the application is running in a local development environment.
          CAS is automatically circumvented when the application is running in a local development environment. The VT
          PID that is set here is what the CAS authentication call will return.

###### Notable settings

- CSRF
    - @see [CodeIgniter Security Library Reference]
        - `security.headerName`: This setting should only be changed when you fully understand how it will affect the
          application. In general there is no reason to modify this configuration.
        - `security.cookieName`: The name of the CSRF cookie that will be sent from the browser. It is suggested but not
          necessary to modify this configuration unless for some reason a cookie collision occurs.
        - `security.expires`: Determines on when the CSRF cookie will expire from the time the server provided the
          cookie. In general the 7200 seconds time out is acceptable.
        - `security.regenerate`: Determines if the CSRF token will be regenerated upon every submission. This should be
          set to true in general. Only change this setting to false if you encounter a specific need to do so and or
          experiencing issues with CSRF. It is highly recommended that the application is coded to work with CSRF
          regeneration set to true.
- LOGGER
    - `logger.threshold`: This setting should be set to log level 4 or lower in production and pre-production. It is
      recommended to set the threshold to 8 while on local development environments.

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>

[CodeIgniter Security Library Reference]: <https://codeigniter.com/user_guide/libraries/security.html?highlight=csrf#token-regeneration>

[CodeIgniter Database Configuration]: <https://codeigniter.com/user_guide/database/configuration.html>
