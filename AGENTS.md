# AGENTS.md

## Project Overview and Architecture

This is a CodeIgniter 4 application that serves a Vue.js-based frontend. The backend is structured using MVC principles, with Controllers handling requests, Models managing data interactions, and Entities representing data structures. The application also utilizes Traits for reusable code segments and includes database migrations, seeds, and fabrications for database management. The project also contains a submodule CIDSAF that works in conjunction with the main application. 

### Backend Directory Map

```
app/
├── Config/               # CI4 config classes (App, Routes, Filters, SEO, Analytics, ApplicationConstants, etc.)
├── Controllers/
│   ├── Api/
│   │   ├── Restricted/   # Auth-guarded API endpoints (extend SAITRestController from CIDSAF)
│   │   └── NonRestricted/# Public API endpoints
│   └── Cli/              # CLI-only controllers
├── Database/
│   ├── Fabrications/     # Test data fabricators
│   ├── Migrations/       # Database migrations
│   └── Seeds/
│       └── DevelopmentOnlySeeds/ # Dev-only seeds (never run in production)
├── Entities/             # CI4 Entity classes
├── Commands/             # CLI Spark commands (extend CodeIgniter\CLI\BaseCommand); none in this project by default — add here when needed
├── Filters/              # App-specific filter overrides (.gitkeep only by default); base AuthGuard* implementations live in CIDSAF/app/Filters/
├── Helpers/              # Global procedural helpers (formValidation_helper.php)
├── Libraries/            # Custom libraries (QRCode.php)
├── Models/               # CI4 Model classes
├── Services/             # Application services (FrameWorkView.php)
├── Traits/               # App-level reusable traits: LogTrait, ParameterValidationTrait, EnvironmentTrait
│                         # CIDSAF provides additional shared traits: UserFactoryTrait, ModelEntityTrait, CasTrait, LdapTrait, AutoDisableUserTrait, UserLastLoginTrait
└── Views/                # Views: system/ (build_version.php, applicationNavigation.php, headIncludeCss.php, headIncludeJs.php, reportAnIssue.php), email/ (notification templates), viewParts/ (sendForm.php), samples/
```

### Key Architecture Patterns

- **Base controllers**: Web controllers extend `SAITController`; Vue SPA entry-point controllers extend `SAITVueController`; API controllers extend `SAITRestController`; CLI-only controllers extend `SAITCLIController`. All four are provided by the CIDSAF submodule (`CIDSAF/app/Controllers/Abstracted/`). Import them as `use App\Controllers\Abstracted\SAITController` (etc.). The default route (`/`) maps to `HomeVue::index` which serves the Vue SPA via `SAITVueController`.
- **Authentication**: CAS-based auth via `AuthGuard*` filters registered in `app/Config/Filters.php`. Available aliases: `authGuardCAS`, `authGuardCASAPI`, `authGuardCASPublic`, `authGuardCASAPIPublic`, `authGuardCLI`, `authGuardPublic`. API routes use `authGuardCASAPI`; web routes use `authGuardCAS`.
- **Current user**: Injected as `$this->request->currentUser` (a `CurrentUser` library instance) by the CAS filter. Permission checks use `$this->request->currentUser->hasPermission('permission.key')`, `hasPermissions([...])`, or `hasOneOfPermissions([...])`. In `initController`, store as `$this->currentUser = $this->request->currentUser ?? getCurrentUser();` to prepare for PHP 8.4+ dynamic property restrictions (see `ExampleAPI.php`).
- **Global helpers**: `app/Common.php` defines `baseView()`, `frameWorkView()`, `accessDenied()`, and `getCurrentUser()` available in all controllers.
- **Application constants**: `app/Config/ApplicationConstants.php` defines HTTP method constants (`HTTP_METHOD_GET`, etc.), log level constants (`LOG_LEVEL_DEBUG`, etc.), exception code constants, database error codes (`DATABASE_DUPLICATE_ENTRY`), common limits (`DATABASE_MINIMUM_RECORD_ID`, `NO_ERRORS`), date validation constants (`REQUIRED_YEAR_CHARACTER_COUNT`, etc.), file/email constants (`FILE_UPLOAD_PATH`, `EMAIL_DOMAIN_VT`), email subject constants (`USER_ACCOUNT_DISABLE_EMAIL_SUBJECT`), and view constants (`BASE_VIEW`, `DIRECTORY_EMAIL_VIEWS_ADMIN`, `USER_ACCOUNT_DISABLE_EMAIL_VIEW`). Note: the email directory constant is named `DIRECTORY_EMAIL_VIEWS_ADMIN` (not `DIRECTORY_EMAIL_VIEWS`). Always use these instead of raw values.
- **API route pattern**: Routes follow `/Api/Restricted/{Resource}/index` with explicit `options`, `get`, `post`, `put`, `delete` declarations per method in `app/Config/Routes.php`. The `$methodsAllowed` array in each controller gates which HTTP verbs are accepted (see `ExampleAPI.php`).
- **CLI commands**: Custom Spark commands belong in `app/Commands/` (directory not pre-created; add when needed) and extend `CodeIgniter\CLI\BaseCommand`. CIDSAF provides built-in commands in `CIDSAF/app/Commands/`.
- **Email views**: Place application-specific email templates in `app/Views/email/`. The `app/Views/email/` directory ships empty (`.gitkeep` only). Use CIDSAF-provided email sending utilities as referenced in CIDSAF documentation.
- **Application navigation**: The server-side navigation HTML lives in `app/Views/system/applicationNavigation.php` (renders the `#vt_main_nav` list). The Vue front end mounts a separate `NavApp` Vue instance on `#vt_main_nav` via `AppNavigation.vue` (`src/views/system/AppNavigation.vue`).
- **App startup constants**: `ApplicationConstants.php` also defines `SAIT_LOGO` (path to the DSA logo file) and `IS_BASE_APP` (`true`), both guarded with `defined()`.
- **CIDSAF submodule**: To update CIDSAF in an established project after a git pull, run:
  ```bash
  git submodule update --init --recursive --remote
  ```

## Access

- Never access the following files and/or directories:
    - .env
    - .githooks
    - .git
    - .editorconfig
    - .gitattributes
    - .gitlab-ci.yml
    - .gitmodules
    - pipeline.env

## Setup, Initialization, and Development

To set up the project, run the following commands from the project root:

```bash
./Setup.sh
```

Use the following file to build the frontend assets.
```bash
./Build.sh
```

The database initialization can be performed using the following command:
```bash
./InitializeDB.sh
```

Additional development-only seeds can be applied (if available in the project) using the following command:
```bash
php spark db:seed App\\Database\\Seeds\\DevelopmentOnlySeeds\\RunDevOnlySeeds
```

> **Note**: The `app/Database/Seeds/DevelopmentOnlySeeds/` directory does not exist by default in this project. The available seeds are `Initialize.php` (calls `FWInitialize` from CIDSAF and any app-specific seeds) and `SampleUsers.php` (fake users for development; never run in production). This project's README documents an `Employees` seed under `DevelopmentOnlySeeds` — add it there if/when created. Never run development-only seeds in production.

## Code Style Guidelines

- Follow PSR-12 coding standards.

### Doc Block and File Formatting Standards

#### General Rules
- Every PHP file in the app directory (Controllers, Models, Entities, Traits, Database/Migrations, Database/Seeds, Database/Fabrications) must have a single doc block immediately before the class declaration, after all use statements.
- The doc block must include:
  - A concise description of the file/class purpose.
  - The current version (from app/Views/system/build_version.php or the latest build date).
  - The correct namespace.
  - Copyright statement.
  - Any relevant exception statements (e.g., `@noinspection PhpUnused`).
- Do not include the class name in the doc block summary.
- If multiple doc blocks exist, consolidate into one and remove the rest.
- Remove any redundant exception suppressions (e.g., those flagged as "Redundant suppression").
- Do not add new exception suppressions unless already present.
- Ensure proper formatting and indentation for readability.
- Place blank lines between:
  1. The opening `<?php` tag and the namespace declaration.
  2. The namespace declaration and the use statements.
  3. The closing of the use statements and the start of the doc block.
- End the doc block with `*/` on a new line, followed by the class declaration.
- End the class with a comment indicating the end of the class, e.g., `} // End ControllerName`.

---

### Controller Doc Block Template

```
<?php

namespace [namespace];

use [necessary imports];

/**
 * [Controller Description]
 * @version 2.4.0_873_9d151f3_2026-03-20_16:46:56
 * @package [namespace]
 * @copyright Virginia Tech, All Rights Reserved.
 * [Exception statements]
 */
class [ControllerName] extends [BaseController]
{
    // Controller methods and properties
} // End ControllerName
```

#### Instructions
- Replace `[Controller Description]` with a brief summary of the controller's purpose.
- Replace `[version]` with the current build version.
- Replace `[namespace]` with the actual namespace.
- Replace `[necessary imports]` with all required use statements.
- Replace `[Exception statements]` with any relevant exception suppressions, one per line, only if already present.
- Replace `[ControllerName]` and `[BaseController]` with the actual class and base class names.
- Ensure only one doc block exists before the class declaration.
- Do not include the controller name in the doc block summary.
- Do not add new exception suppressions unless already present.
- Remove redundant suppressions.
- Ensure proper formatting and blank lines as described above.

---

## Other File Types

Apply the same doc block and formatting rules to:
- Models
- Entities
- Traits
- Database/Migrations
- Database/Seeds
- Database/Fabrications

For these files, use a concise description relevant to the file type (e.g., "Provides the user entity.", "Trait for logging.", "Database migration for users table.").

---

## Example for a Model

```
<?php

namespace App\Models;

use App\Entities\User;
use CodeIgniter\Model;

/**
 * Provides the user model.
 * @version 2.4.0_873_9d151f3_2026-03-20_16:46:56
 * @package App\Models
 * @copyright Virginia Tech, All Rights Reserved.
 */
class User extends Model
{
    // Model properties and methods
} // End User
```

---

## Example for a Trait

```
<?php

namespace App\Traits;

/**
 * Trait for logging.
 * @version 2.4.0_873_9d151f3_2026-03-20_16:46:56
 * @package App\Traits
 * @copyright Virginia Tech, All Rights Reserved.
 */
trait LogTrait
{
    // Trait methods
} // End LogTrait
```

---

## Example for a Migration

```
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Database migration for users table.
 * @version 2.4.0_873_9d151f3_2026-03-20_16:46:56
 * @package App\Database\Migrations
 * @copyright Virginia Tech, All Rights Reserved.
 */
class UsersMigration extends Migration
{
    // Migration methods
    
    /**
     * Performs the database actions needed to establish the table.
     * @return void
     */
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        $this->db->query("");
        
        $this->db->enableForeignKeyChecks();
    }
    /**
     * Performs the database actions needed to destruct the table.
     * @return void
     */
    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable("");
        $this->db->enableForeignKeyChecks();
    } // End down
} // End UsersMigration
```

---

## Frontend architecture

The frontend is built using Vue.js and its source code is located in the frontend directory. The frontend follows the following structure:

```
frontend/
├── e2e/                  # End-to-end tests
├── public/               # Public assets
├── src/                  # Source code
│   ├── assets/           # Static assets like images and stylesheets
│   ├── components/       # Vue components
│   │   ├── standard/     # Reusable SA standard components (SAButton, SADialog, SAForm, SAInputText, UserGuide, etc.)
│   │   ├── __tests__/    # Component unit tests
│   │   └── ...           # App-specific components (SAITDataTable.vue, SAITForm.vue, SALoadingOverlay.vue, BackgroundContainer.vue, CodeOutputSection.vue, CopyToClipBoardIconButton.vue, SAResponsiveTableExample.vue, CalendarEventForm.vue)
│   ├── composables/      # Vue composables for reusable logic
│   ├── exceptions/       # Custom exception handling (AppException.js)
│   ├── router/           # Vue router configuration (index.js)
│   ├── services/         # API service calls
│   ├── state/            # Application-wide reactive state (AppState.js)
│   ├── tests/            # Frontend unit tests (Vitest + @vue/test-utils)
│   │   └── unit/         # Component/view unit tests
│   ├── views/            # Vue views for different pages
│   │   └── system/       # System views (AppNavigation.vue, NotFound.vue, ServerError.vue)
│   ├── App.vue           # Root Vue component
│   ├── main.js           # Entry point for the Vue application
│   └── vt-theme.js       # Custom PrimeVue Virginia Tech theme preset
├── eslint.config.js      # ESLint configuration
├── .gitignore            # Git ignore file
├── .prettierrc.json      # Prettier configuration
├── index.html            # Main HTML file
├── jsconfig.json         # JavaScript configuration
├── package.json          # NPM package configuration
├── package-lock.json     # NPM package lock file
├── playwright.config.js  # Playwright test configuration
├── vite.config.js        # Vite build tool configuration
├── README.md             # Frontend documentation
└── vitest.config.js      # Vitest test configuration
```

### Rules for formatting frontend files:

- When adding new Vue views or components, follow the src/views/BlankVue.vue as a template for consistency. You may use the prompt specified in Documentation/README_topics/Prompts.md to generate new views or components.
- For new or existing services in src/services, follow the src/services/BlankService.js as a template. You may use the prompt specified in Documentation/README_topics/Prompts.md to generate new services.
- Ensure it uses the Options API.
- At the top of the .vue file, include:
    - A brief description of the component/view's purpose on the first line.
    - The current version (from app/Views/system/build_version.php or the latest build date) on the second line.
    - The next line should be blank.
    - Followed by the opening `<script>` tag on the next line as shown below.

---
```
// Provides the blank component view.
// @version 2.4.0_873_9d151f3_2026-03-20_16:46:56

<script>
```

- When adding individual components within a .vue file, ensure to follow the Usage section included in a docblock at the top of each file in the src/components/standard directory for consistency.

### Key Frontend Patterns

- **UI library**: PrimeVue 4 (`primevue`, `@primevue/themes`) with a custom Virginia Tech preset defined in `src/vt-theme.js`. Always use SA-prefixed wrapper components from `src/components/standard/` (e.g., `SAButton`, `SADialog`, `SAForm`, `SAInputText`) rather than raw PrimeVue components. Use `Fluid` (from `primevue/fluid`) as the top-level layout wrapper in view templates.
- **Application state**: `src/state/AppState.js` exports a singleton `reactive` object (`AppState`). Key properties: `AppState.currentUser` (user info, permissions, and helper methods `hasPermission()`, `hasPermissions()`, `hasOneOfPermissions()`), `AppState.csrf` (CSRF token via `.get()`/`.set()`), `AppState.baseUrl` (computed base URL via `.get()`).
- **Toast notifications**: Import `toastError`, `toastSuccess`, `toastInfo`, `toastUserError`, `toastMessage` from `src/composables/ToastHandlers.js` and call them with `this` context. A `<Toast position="top-left" />` must be present in the template.
- **Form validation**: Uses Vuelidate (`@vuelidate/core`, `@vuelidate/validators`). Custom validators are in `src/composables/ValidationHelpers.js`: `requiredWithFieldName` (validates non-empty field with a named error message). Additional validators `requiredWithCustomMessageFromAPI`, `requiredIfWithCustomMessageFromAPI`, `requireYesNoWithCustomMessage` may be added as needed following the same pattern.
- **API services**: All services extend `AjaxService` (`src/services/AjaxService.js`), which wraps Axios and handles CSRF token refresh automatically. Use `BlankService.js` as the template when creating new services. Specialized built-in services: `CurrentUserService` (fetches current user on app init), `FileUploadService` (multipart/form-data uploads), `FileDownloadService` (blob downloads), `UsersService`, `UserGroupsService`, `PermissionsService`.
- **Page titles**: Use `PageTitleManager` from `src/composables/PageTitleManager.js` — instantiate in `created()` hook as `this.pageTitleManager = new PageTitleManager(this.pageTitle)`. Call `this.pageTitleManager.setPageTitle(title)` to update the title dynamically after mount.
- **Utility composables**: `CI4Converters.js` (format CI4 timestamps/null values via `formatCI4Timestamps`, `formatNA`; generate UUIDs via `getUID`), `BytesConverter.js` (format byte sizes), `AppHelpers.js` (format phone numbers), `CommonOptions.js` (shared dropdown options: `USStates`, `YesNoOptions`, `YesNoBooleanOptions`), `Introduction.js` (console branding message, instantiated in `main.js`).
- **Router**: Uses `createWebHashHistory` (`#`-based routing) — factor this in when constructing URLs or deep links.
---

## Testing

### Backend (PHPUnit)

```
tests/
├── database/                    # Database tests
├── session/                     # Session tests
├── unit/                        # Unit tests (e.g., HealthTest.php)
└── _support/                    # Test support libraries
```

Run all backend tests from the project root:
```bash
php vendor/bin/phpunit
```

Run a specific test directory:
```bash
php vendor/bin/phpunit tests/unit
```

### Frontend (Vitest + Playwright)

Run frontend unit tests:
```bash
cd frontend && npm run test:unit
```

Run end-to-end tests:
```bash
cd frontend && npm run test:e2e
```

Frontend unit tests use `vitest` + `@vue/test-utils`. Test files live in `frontend/src/tests/unit/` (subdirectories: `views/` and `components/`). When writing tests, 
stub standard components (e.g., `SADialog`, `SASelect`) and mock `AppState` properties (see `MainView.test.js` for the 
established pattern).

---
## Summary

Follow these standards for every file in the app and/or frontend directories to ensure documentation consistency and 
maintainability. If you update a file, always check and update the doc block to match these rules.
