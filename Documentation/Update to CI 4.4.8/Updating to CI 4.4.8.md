Updating to CI 4.4.8
------------------------------

1) Delete `/vendor` directory.
2) Delete `/composer.lock` file.
3) Run `composer install` in root of project. 
3) Update the `CIDSAF` submodule.

```php
git submodule update --init --recursive --remote
```
4) Replace `/spark` with a copy of `/CIDSAF/spark`.
5) Replace all files located in `/app/Views/errors` from `/CIDSAF/app/Views/errors/`.
4) Copy `/CIDSAF/public/index.php` to `/public/index.php`.
5) Update `/public/index.php` file.
   1. Add code from `/Documentation/Update to CI 4.4.8/code_parts/public/index.php`.
      - Add the code below the `new CodeIgniter\Config\DotEnv(ROOTPATH))->load()` statement. ~line 45.
      - The code should be before the `\\ Define ENVIRONMENT`.
6) Update the application's configuration files for CI 4.4.8.
   1. Rename, but do not let IDE update search for references or comments, `/app/Config` directory to `/app/Config.bk`.
   2. Copy `/CIDSAF/vendor/codeigniter4/framework/app/Config` directory to `/app/` directory.
   3. Copy the following files from `/app/Config.bk/` to `/app/Config` directory. 
      - `Analytics.php`
      - `ApplicationConstants.php`
      - `SEO.php`
   4. Update the `$appTimezone` in `/app/Config/App.php` file.
      - Set the timezone to `American/New_York`.
   5. Update `$psr4` property in `/app/Config/Autoload.php` file.
      - Add the index below into the `$psr4` property.
      
      ```php
      'CIDSAFEmailViews' => ROOTPATH.'CIDSAF/app/Views/email/',
      ```
   6. Update the `Constants.php` file.
      1. Replace the code. 
      
      - Needle: `defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');`
      - Replacement: `defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH.'CIDSAF/vendor/autoload.php');`
   
      2. Added the following code to the end of the file.
      
      ```php
      // Loading the application's global constants.
      require_once('ApplicationConstants.php');
      ``` 
   7. Update the `ContentSecurityPolicy.php` file.
      - Set `$reportOnly` property to `true`.
      - Replace `$scriptSrc` with the following code.
      
      ```php
      public $scriptSrc = [
        'self',
        'https://www.assets.cms.vt.edu/',
      ]; 
      ```
      
      - Replace `$imageSrc` property with the following code.
      
      ```php
      public $imageSrc = [
        'self',
        'https://www.assets.cms.vt.edu/',
        'https://assets.cms.vt.edu/',
      ];
      ```      

      - Replace `$fontSrc` property with the following code.
      ```php
      public $fontSrc = [
        'self',
        'https://www.assets.cms.vt.edu',
      ];
      ```      

      - Set `$autoNonce` to `false`.
   7. Update `CURLRequest.php` file.
      - Set `$shareOptions` to false.
   8. Update `Database.php` file.
      1. Replace the following line of code in the `$default` property.
      - Needle: `'DBDebug' => true,`
      - Replacement: `'DBDebug' => (ENVIRONMENT !== 'production'),`
   9. Update `Email.php` file.
      1. Set `$emailFrom` property to `NoReply@vt.edu`.
      2. Set `$fromName` property to `Student Affairs IT`.
   10. Update `Features.php` file.
       - Set `$autoRoutesImproved` property to `false`.
   11. Update `Filters.php` file.
       1. Use the `Documentation/Update to CI 4.4.8/code_parts/app/Config/Filters.php` file as a reference.
       2. Due diligence needs to be done when updating this file. 
          i. Ensure that the following controller filters are present in the import statements.
       
          ```php
          use App\Filters\AuthGuardCAS;
          use App\Filters\AuthGuardCASAPI;
          use App\Filters\AuthGuardCASAPIPublic;
          use App\Filters\AuthGuardCASPublic;
          use App\Filters\AuthGuardCLI;
          use App\Filters\AuthGuardPublic;
          ``` 
          ii. Ensure the following `$aliases` property is updated.
       
          ```php 
          'authGuardCAS' => AuthGuardCAS::class,
          'authGuardCASAPI' => AuthGuardCASAPI::class,
          'authGuardCASPublic' => AuthGuardCASPublic::class,
          'authGuardCASAPIPublic' => AuthGuardCASAPIPublic::class,
          'authGuardCLI' => AuthGuardCLI::class,
          'authGuardPublic' => AuthGuardPublic::class,
          ```
          
       3. Ensure that the following are enabled/disabled in the `$globals` property. 
          1. Enable in `before` index.
             - `csrf`
             - `invalidchars`
          2. Enable in `after` index.
             - `secureheaders`
          3. Disable in `before` index.
              - `honeypot`
          4. Disable in `after` index.
              - `toolbar` 
       4. This section of the instructions makes no assumptions on what filters are set in the `$filters` property.
          - You will have to ensure the filters are set correctly as they previously were before updating the config files.
   12. Update `Paths.php` file.
      1. Update `$systemDirectory` property.
   
      ```php
      public $systemDirectory = __DIR__.'/../../CIDSAF/vendor/codeigniter4/framework/system';
      ```

   13. Update `Routes.php` file.
      - **NOTE**: The `Routes.php` file has been majorly updated by the CI team. 
      - The instructions below is the only change needed in this file. The routes have moved into the `Routing.php` file.
      - Needle: `$routes->get('/', 'Home::index');`
      - Replacement: `$routes->get('/', 'HomeVue::index');`
   14. Update `Routing.php` file.
       - Set `$defaultController` property to `HomeVue`.
       - Set `$autoRoute` property to `true`.
   15. Update `Services.php` file.
       - Add the code from `Documentation/Update to CI 4.4.8/code_parts/app/Config/Services.php` to the bottom of file.
       - Ensure the correct imports are added to the `Services.php` file. 
7) Update frontend directory to switch to Vite.
   1. Rename the frontend directory to frontend.bk. 
   2. Copy `/CIDSAF/frontend` to `/frontend`.
   3. Add any dependencies added to `/frontend.bk/package.json` file that is missing from `/frontend/package.json`.
   4. Copy any missing components, composables, services, and views to `/frontend/` that is present in `/frontend.bk/`.
   5. Move all routes from `/frontend.bk/main.js` to `/frontend/router/index.js`.
   6. Correct the pathing to the views in the `/frontend/router/index.js` file. 
8) 