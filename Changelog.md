# Changelog #

BaseApp versions are denoted below:

## 1.2.0 ##

#### Breaking changes ####

The update from CI 2.4.1 to 4.3.1 has introduced breaking changes into baseapp.
The following files need to be compared to the `CIDSAF/vendor/codeigniter4/framework/` files to verify
the changes to baseapp match a project previously started with baseapp.
Note: If an instruction below indicated to match the file against the CI4 framework, the file to match will be
located in `CIDSAF/vendor/codeigniter4/framework/`.

See souces below for references.

##### Files that need to be updated in project. #####

*The following files will need to be compared and reviewed:*

- /spark
    - The file needs to be updated to match CI4 framework.
- /public/index.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/App.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - It is important that the `$sessionSavePath` is now set to an empty string.
- /app/Config/Autoload.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - CI4 has changed how the autoloading system works.
    - It is now important that the PS-4 autoloading paths are defined in the autoload.php configuration file or the
      application will not function correctly. See `App/Config/Autoload.php` in baseapp to see how the PSR-4 autoloads
      need to be defined.
- /app/Config/Cache.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Constants.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - Ensure that the file includes the application configurations constant file at the bottom.
- /app/Config/ContentSecurityPolicy.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Cookie.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/CURLRequest.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Database.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
- /app/Config/DocTypes.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Email.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
- /app/Config/Encryption.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Events.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Exceptions.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Feature.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Filters.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - Make sure that the previous filter definitions and settings are included from the old version of the configuration
      file.
- /app/Config/Format.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Generators.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Honeypot.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Images.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Kint.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Logger.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Migrations.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Mimes.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Modules.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Pager.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Paths.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - It is important to make sure that the defined paths from the old version of the file are imported into the new
      version of the configuration file.
- /app/Config/Publisher.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Routes.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - It is important to set `$routes->setAutoRoute(false)` to true.
    - It is important to ensure the routes set in the old version of the file are included in the new version.
- /app/Config/Security.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Services.php
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - It is important to re-add the following methods from the old version of the file:
        - SAEmail
        - FrameWorkView
        - session
- /app/Config/Toolbar.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/UserAgents.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/Validation.php
    - The file needs to be updated to match CI4 framework.
- /app/Config/View.php
    - The file needs to be updated to match CI4 framework.
- /env
    - The file needs to have the new configurations from the CI4 framework incorporated.
    - Any existing .env file will need to also be updated.

###### PHPCAS #####

*Note:* The phpCAS package was updated during the process of bringing CIDSAF and BaseApp up to speed. There should be no
need for any changes within an application that used BaseApp as the start of its project. The changes to the phpCAS
package is documented here only for reference.

Sources:

- [Upgrading from 4.3.0 to 4.3.1](https://codeigniter.com/user_guide/installation/upgrade_431.html)
- [Upgrading from 4.2.12 to 4.3.0](https://codeigniter.com/user_guide/installation/upgrade_430.html)
- [Upgrading from 4.2.11 to 4.2.12](https://codeigniter.com/user_guide/installation/upgrade_4212.html)
- [Upgrading from 4.2.10 to 4.2.11](https://codeigniter.com/user_guide/installation/upgrade_4211.html)
- [Upgrading from 4.2.9 to 4.2.10](https://codeigniter.com/user_guide/installation/upgrade_4210.html)
- [Upgrading from 4.2.7 to 4.2.8](https://codeigniter.com/user_guide/installation/upgrade_428.html)
- [Upgrading from 4.2.6 to 4.2.7](https://codeigniter.com/user_guide/installation/upgrade_427.html)
- [Upgrading from 4.2.5 to 4.2.6](https://codeigniter.com/user_guide/installation/upgrade_426.html)
- [Upgrading from 4.2.3 to 4.2.5](https://codeigniter.com/user_guide/installation/upgrade_425.html)
- [Upgrading from 4.2.2 to 4.2.3](https://codeigniter.com/user_guide/installation/upgrade_423.html)
- [Upgrading from 4.2.1 to 4.2.2](https://codeigniter.com/user_guide/installation/upgrade_422.html)
