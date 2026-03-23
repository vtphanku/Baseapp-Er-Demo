# AGENTS.md

## Project Overview

**HR Employee Relations (ER) Case Tracker** — a CodeIgniter 4 application serving a Vue.js SPA frontend.
The backend follows MVC principles (Controllers, Models, Entities). The project includes the **CIDSAF**
submodule (`CIDSAF/`), which provides base controllers, filters, traits, commands, services, and shared
infrastructure. When starting a new project from this template, mirror this repository via Git and then
customize it (see `Documentation/README_topics/Starting_new_project_using_baseapp.md`).

**Current build version:** `2.4.0_873_9d151f3_2026-03-20_16:46:56`
(Canonical source: `app/Views/system/build_version.php`)

---

## Backend Directory Map

```
app/
├── Config/               # CI4 config classes (App, Routes, Filters, SEO, Analytics, ApplicationConstants, etc.)
├── Controllers/
│   ├── Home.php          # Default web controller (extends SAITController)
│   ├── Login.php         # CAS login entry point (extends SAITController)
│   ├── Logout.php        # CAS logout (uses CasTrait + LogTrait)
│   ├── Api/
│   │   ├── Restricted/   # Auth-guarded API endpoints (extend SAITRestController) — ExampleAPI.php included
│   │   └── NonRestricted/# Public API endpoints
│   └── Cli/              # CLI-only controllers (extend SAITCLIController)
├── Database/
│   ├── Fabrications/     # Test data fabricators
│   ├── Migrations/       # Database migrations (FileAccessPermissions, CalendarEvents, and app-specific)
│   └── Seeds/
│       ├── Initialize.php              # Calls FWInitialize from CIDSAF + app seeds
│       ├── SampleUsers.php             # Fake users for dev — never run in production
│       └── DevelopmentOnlySeeds/       # Dev-only seeds (RunDevOnlySeeds runner goes here)
├── Entities/             # CI4 Entity classes — ExampleEntity.php included
├── Commands/             # CLI Spark commands (extend CodeIgniter\CLI\BaseCommand) — add here when needed
├── Filters/              # App-specific filter overrides; AuthGuard* implementations live in CIDSAF/app/Filters/
├── Helpers/              # Global procedural helpers (formValidation_helper.php, test_helper.php)
├── Libraries/            # Custom libraries (QRCode.php)
├── Models/               # CI4 Model classes — ExampleModel.php included
├── Services/             # Application services (FrameWorkView.php)
├── Traits/               # App-level traits: LogTrait, ParameterValidationTrait, EnvironmentTrait
└── Views/
    ├── main.php
    ├── email/            # Application email templates (empty by default, .gitkeep)
    ├── errors/           # Error views
    ├── samples/          # Sample views (fileupload.php)
    ├── system/           # build_version.php, applicationNavigation.php, headIncludeCss.php,
    │                     #   headIncludeJs.php, reportAnIssue.php
    └── viewParts/        # sendForm.php
```

### CIDSAF Submodule (`CIDSAF/app/`)

CIDSAF provides the shared infrastructure this project builds on top of. Key items:

| Path | Description |
|------|-------------|
| `CIDSAF/app/Controllers/Abstracted/` | `SAITController`, `SAITVueController`, `SAITRestController`, `SAITCLIController`, `BaseController` |
| `CIDSAF/app/Controllers/HomeVue.php` | Default `/` route controller (extends `SAITVueController`) |
| `CIDSAF/app/Filters/` | `AuthGuardCAS`, `AuthGuardCASAPI`, `AuthGuardCASAPIPublic`, `AuthGuardCASPublic`, `AuthGuardCLI`, `AuthGuardPublic` |
| `CIDSAF/app/Traits/` | `UserFactoryTrait`, `ModelEntityTrait`, `CasTrait`, `LdapTrait`, `AutoDisableUserTrait`, `UserLastLoginTrait`, `LogTrait`, `ParameterValidationTrait`, `EnvironmentTrait` |
| `CIDSAF/app/Commands/` | Built-in Spark commands (`Fabricate`, `Users/`, `Generators/`) |

Import CIDSAF base classes as:
```php
use App\Controllers\Abstracted\SAITController;
use App\Controllers\Abstracted\SAITVueController;
use App\Controllers\Abstracted\SAITRestController;
use App\Controllers\Abstracted\SAITCLIController;
```

To update CIDSAF in an established project after a `git pull`:
```bash
git submodule update --init --recursive --remote
```

---

## Key Architecture Patterns

### Controllers

- **Web controllers** extend `SAITController`.
- **Vue SPA entry point** controllers extend `SAITVueController`. The default route (`/`) maps to `HomeVue::index` (provided by CIDSAF).
- **API controllers** extend `SAITRestController`. Use `ExampleAPI.php` as the reference implementation.
- **CLI-only controllers** extend `SAITCLIController`.
- **Custom Spark commands** go in `app/Commands/` and extend `CodeIgniter\CLI\BaseCommand`.

### Authentication

CAS-based auth via `AuthGuard*` filters registered in `app/Config/Filters.php`:

| Alias | Use |
|-------|-----|
| `authGuardCAS` | Web routes |
| `authGuardCASAPI` | API routes (restricted) |
| `authGuardCASPublic` | Public web routes with optional CAS |
| `authGuardCASAPIPublic` | Public API routes with optional CAS |
| `authGuardCLI` | CLI routes |
| `authGuardPublic` | Fully public routes |

### Current User

Injected as `$this->request->currentUser` by the CAS filter. In `initController`, always capture it as:
```php
$this->currentUser = $this->request->currentUser ?? getCurrentUser();
```
This prepares for PHP 8.4+ dynamic property restrictions (see `ExampleAPI.php`).

Permission checks:
```php
$this->request->currentUser->hasPermission('permission.key')
$this->request->currentUser->hasPermissions(['perm.a', 'perm.b'])
$this->request->currentUser->hasOneOfPermissions(['perm.a', 'perm.b'])
```

### Global Helpers (`app/Common.php`)

`baseView()`, `frameWorkView()`, `accessDenied()`, `getCurrentUser()` — available in all controllers.

### Application Constants (`app/Config/ApplicationConstants.php`)

Always use these constants instead of raw values:

| Constant | Value / Purpose |
|----------|----------------|
| `HTTP_METHOD_GET/POST/PUT/DELETE/OPTIONS` | HTTP verb strings |
| `LOG_LEVEL_EMERGENCY` … `LOG_LEVEL_DEBUG` | Log levels 1–8 |
| `DATABASE_DUPLICATE_ENTRY` | `1062` |
| `DATABASE_MINIMUM_RECORD_ID` | `1` |
| `NO_ERRORS` | `0` |
| `INVALID_ARGUMENT_EXCEPTION` … `EMAIL_SEND_EXCEPTION` | Exception codes 11–18 |
| `REQUIRED_YEAR_CHARACTER_COUNT`, `REQUIRED_MIN/MAX_MONTH_NUMBER`, `REQUIRED_MIN_DAY_NUMBER` | Date validation |
| `FILE_UPLOAD_PATH` | `WRITEPATH.'uploads/'` |
| `BASE_VIEW` | `'system/baseView'` |
| `EMAIL_DOMAIN_VT` | `'@vt.edu'` |
| `USER_ACCOUNT_DISABLE_EMAIL_SUBJECT` | Email subject string |
| `DIRECTORY_EMAIL_VIEWS_ADMIN` | `'email/'` (note: constant name is `DIRECTORY_EMAIL_VIEWS_ADMIN`) |
| `USER_ACCOUNT_DISABLE_EMAIL_VIEW` | Email view path |
| `SAIT_LOGO` | Path to VT DSA logo |
| `IS_BASE_APP` | `true` |

### API Route Pattern

Routes follow `/Api/Restricted/{Resource}/index` with explicit `options`, `get`, `post`, `put`, `delete`
method declarations in `app/Config/Routes.php`. Each controller gates allowed verbs via `$methodsAllowed`.

Example route block in `app/Config/Routes.php`:
```php
/** API Restricted */
$routes->options('Api/Restricted/Example/index', 'Api\Restricted\ExampleAPI::options');
$routes->get('Api/Restricted/Example/index', 'Api\Restricted\ExampleAPI::index');
$routes->post('Api/Restricted/Example/index', 'Api\Restricted\ExampleAPI::create');
$routes->put('Api/Restricted/Example/index/(:num)', 'Api\Restricted\ExampleAPI::update/$1');
$routes->delete('Api/Restricted/Example/index/(:num)', 'Api\Restricted\ExampleAPI::delete/$1');
```

### Email Views

Place application email templates in `app/Views/email/`. Use CIDSAF email utilities to send them.
The constant `DIRECTORY_EMAIL_VIEWS_ADMIN` (not `DIRECTORY_EMAIL_VIEWS`) resolves to `'email/'`.

### Application Navigation

- Server-side nav HTML: `app/Views/system/applicationNavigation.php` (renders `#vt_main_nav`).
- Vue frontend mounts a separate `NavApp` instance on `#vt_main_nav` via `AppNavigation.vue`.

---

## Access

Never access, read, or modify the following:
- `.env`
- `.githooks`
- `.git`
- `.editorconfig`
- `.gitattributes`
- `.gitlab-ci.yml`
- `.gitmodules`
- `pipeline.env`

---

## Setup, Initialization, and Development

```bash
# Full project setup (do NOT run on an already-established server)
./Setup.sh

# Build frontend assets
./Build.sh

# Initialize database (runs migrations + Initialize seed)
./InitializeDB.sh

# Run development-only seeds (never in production)
php spark db:seed App\\Database\\Seeds\\DevelopmentOnlySeeds\\RunDevOnlySeeds
```

> The `DevelopmentOnlySeeds/` directory is not present by default. Add `RunDevOnlySeeds.php` there when
> creating dev-only seeds (e.g., `Employees`). Never include dev seeds in `Initialize.php` or run in production.

---

## Code Style Guidelines

Follow **PSR-12** coding standards throughout.

### Doc Block and File Formatting Standards

#### General Rules

- Every PHP file in `app/` (Controllers, Models, Entities, Traits, Migrations, Seeds, Fabrications) must have
  **one** doc block immediately before the class declaration, after all `use` statements.
- The doc block must include:
  - A concise description of the class/file purpose (do **not** include the class name as the description).
  - `@version 2.4.0_874_e729b9a_2026-03-23_13:37:39
  - `@package` — the actual namespace.
  - `@copyright Virginia Tech, All Rights Reserved.`
  - `@noinspection` lines only if already present in the file; do not add new ones.
- If multiple doc blocks exist, consolidate into one and remove the rest.
- Remove any redundant exception suppressions.
- Blank lines required between:
  1. `<?php` and the `namespace` declaration.
  2. The `namespace` declaration and the `use` statements.
  3. The last `use` statement and the doc block.
- End the class with `} // End ClassName`.

#### PHP File Template

```php
<?php

namespace App\[Subnamespace];

use Some\Dependency;

/**
 * [Concise description of what this class does.]
 * @version 2.4.0_874_e729b9a_2026-03-23_13:37:39
 * @package App\[Subnamespace]
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ClassName extends BaseClass
{
    // ...
} // End ClassName
```

#### Migration Method Doc Blocks

```php
/**
 * Performs the database actions needed to establish the table.
 * @return void
 */
public function up(): void
{
    $this->db->disableForeignKeyChecks();
    // ...
    $this->db->enableForeignKeyChecks();
}

/**
 * Performs the database actions needed to destruct the table.
 * @return void
 */
public function down(): void
{
    $this->db->disableForeignKeyChecks();
    $this->forge->dropTable('table_name');
    $this->db->enableForeignKeyChecks();
} // End down
```

---

## Frontend Architecture

Vue 3 SPA located in `frontend/`. Built with Vite, PrimeVue 4, and a custom Virginia Tech theme preset
(`src/vt-theme.js`). Uses the **Options API** throughout.

### Frontend Directory Map

```
frontend/src/
├── assets/               # Static assets and main.css
├── components/
│   ├── standard/         # SA-prefixed wrapper components (SAButton, SADialog, SAForm, SAInputText,
│   │                     #   SASelect, SADataTable, SACheckbox, SATextarea, SAPassword, SAFileUpload,
│   │                     #   SAAutoComplete, SADatePicker, SAEditor, SAHokieID, SAIconField,
│   │                     #   SAInputMask, SAInputNumber, SAListbox, SAMessage, SAMultiSelect,
│   │                     #   SAOrderList, SAPaginator, SAPanel, SAPickList, SARadioButton,
│   │                     #   SARouterLink, SASelectButton, SAStepper, SATabs, SAUSPhoneNumber,
│   │                     #   SAUSStateSelect, SAYesNoSelectButton, SAAccordion, SACard,
│   │                     #   AppNavigationRouterLink, SAHelpText, UserGuide)
│   ├── __tests__/        # Component unit tests
│   └── ...               # App-specific: SAITDataTable.vue, SAITForm.vue, SALoadingOverlay.vue,
│                         #   BackgroundContainer.vue, CodeOutputSection.vue,
│                         #   CopyToClipBoardIconButton.vue, SAResponsiveTableExample.vue,
│                         #   CalendarEventForm.vue
├── composables/          # AppHelpers.js, BytesConverter.js, CI4Converters.js, CommonOptions.js,
│                         #   Introduction.js, PageTitleManager.js, ToastHandlers.js, ValidationHelpers.js
├── exceptions/           # AppException.js
├── router/               # index.js (createWebHashHistory, lazy-loaded routes)
├── services/             # AjaxService.js (base), BlankService.js (template), CalendarEventsService.js,
│                         #   CurrentUserService.js, FileDownloadService.js, FileUploadService.js,
│                         #   PermissionsService.js, ProductService.js, UserGroupPermissionsService.js,
│                         #   UserGroupsService.js, UsersService.js
├── state/                # AppState.js (singleton reactive object)
├── tests/unit/
│   ├── views/            # MainView.test.js (reference pattern for mocking AppState)
│   └── components/       # SAInputText.test.js, SAInputNumber.test.js, SAInputMask.test.js
├── views/
│   ├── BlankVue.vue      # Template for new views — always use this as the starting point
│   ├── MainView.vue      # Home/landing view
│   ├── ManageUsers.vue   # User management view
│   ├── ManageUserGroups.vue
│   ├── SAFileUploadExample.vue
│   ├── FullCalendarExample.vue
│   ├── SA*View.vue       # Component showcase views for every standard component
│   ├── StepsExample.vue, StepOne/Two/Three.vue, TimelineExample.vue
│   └── system/           # AppNavigation.vue, NotFound.vue, ServerError.vue
├── App.vue
├── main.js               # App bootstrap; fetches current user before mounting
└── vt-theme.js           # Custom PrimeVue Virginia Tech theme preset (SAIT_VT_Preset)
```

### Frontend Formatting Rules

- **New Vue views/components**: Use `src/views/BlankVue.vue` as the template. See prompts in
  `Documentation/README_topics/Prompts.md`.
- **New services**: Use `src/services/BlankService.js` as the template.
- **Options API only** — do not use Composition API (`setup()` block or `<script setup>`).
- Each `.vue` file must begin with:
  ```
  // [Concise description of the component/view's purpose.]
  // @version 2.4.0_874_e729b9a_2026-03-23_13:37:39
  
  <script>
  ```
- Follow the `Usage` doc block at the top of each file in `src/components/standard/` when adding
  those components to a view.

### Key Frontend Patterns

- **UI library**: PrimeVue 4 with `SAIT_VT_Preset` (from `vt-theme.js`). Always use SA-prefixed
  wrapper components from `src/components/standard/`. Use `Fluid` (from `primevue/fluid`) as the
  top-level layout wrapper in view templates.

- **Application state** (`src/state/AppState.js`):
  - `AppState.currentUser` — user info, permissions; methods: `hasPermission()`, `hasPermissions()`,
    `hasOneOfPermissions()`, `isPrivilegedUser()`.
  - `AppState.csrf` — CSRF token via `.get()` / `.set()`.
  - `AppState.baseUrl` — computed base URL via `.get()`.

- **Toast notifications**: Import from `src/composables/ToastHandlers.js`:
  `toastError`, `toastSuccess`, `toastInfo`, `toastUserError`, `toastMessage`.
  Call with `this` context. A `<Toast position="top-left" />` must be present in the template.

- **Form validation**: Vuelidate (`@vuelidate/core`, `@vuelidate/validators`). Custom validators in
  `src/composables/ValidationHelpers.js`: `requiredWithFieldName`.

- **API services**: All services extend `AjaxService`. Use `BlankService.js` as the template.
  `AjaxService` wraps Axios and handles CSRF token refresh automatically.

- **Page titles**: Instantiate `PageTitleManager` in `created()`:
  ```js
  this.pageTitleManager = new PageTitleManager(this.pageTitle);
  ```

- **Router**: `createWebHashHistory` (`#`-based routing). Routes are lazy-loaded.

- **Utility composables**:
  - `CI4Converters.js` — `formatCI4Timestamps`, `formatNA`, `getUID`
  - `BytesConverter.js` — format byte sizes
  - `AppHelpers.js` — format phone numbers
  - `CommonOptions.js` — `USStates`, `YesNoOptions`, `YesNoBooleanOptions`
  - `Introduction.js` — console branding (instantiated at end of `main.js`)

---

## Migrations

Existing migrations in `app/Database/Migrations/`:
- `2022-04-19-121904_FileAccessPermissions.php`
- `2022-04-21-171207_CalendarEvents.php`

Add new migrations here following the naming convention `YYYY-MM-DD-HHMMSS_DescriptiveName.php`.

---

## Testing

### Backend (PHPUnit)

```
tests/
├── database/
├── session/
├── unit/         # e.g., HealthTest.php
└── _support/
```

```bash
# Run all tests
php vendor/bin/phpunit

# Run a specific directory
php vendor/bin/phpunit tests/unit
```

### Frontend (Vitest + Playwright)

```bash
# Unit tests
cd frontend && npm run test:unit

# End-to-end tests
cd frontend && npm run test:e2e
```

Unit test files live in `frontend/src/tests/unit/` (`views/` and `components/` subdirectories).
Use `MainView.test.js` as the reference pattern for:
- Stubbing standard components (`SADialog`, `SASelect`, etc.)
- Mocking `AppState` properties before each test
- Setting up DOM fixtures that views depend on

---

## Starting a New Project from This Template

See `Documentation/README_topics/Starting_new_project_using_baseapp.md` for step-by-step Git mirror
instructions. After mirroring:

1. Update the project name/description in `README.md`.
2. Remove example/demo views from `frontend/src/views/` (`SA*View.vue`, `Steps*`, `Timeline*`, etc.)
   that are not needed.
3. Remove `ExampleAPI.php`, `ExampleEntity.php`, `ExampleModel.php` and replace with app-specific ones.
4. Update `app/Views/system/applicationNavigation.php` for the new app's navigation.
5. Update routes in `app/Config/Routes.php`.
6. Add app-specific migrations under `app/Database/Migrations/`.
7. Add dev-only seeds under `app/Database/Seeds/DevelopmentOnlySeeds/` (with a `RunDevOnlySeeds.php`
   runner seed).
8. Update the `@version 2.4.0_874_e729b9a_2026-03-23_13:37:39

---

## Summary

- Follow PSR-12 for all PHP files.
- Follow the doc block/formatting standards above for every PHP file in `app/`.
- Follow the Vue file header format for every `.vue` file in `frontend/src/`.
- Always use `BlankVue.vue` / `BlankService.js` as templates for new frontend files.
- Always use constants from `ApplicationConstants.php` instead of raw values.
- Always reference `app/Views/system/build_version.php` for the current `@version 2.4.0_874_e729b9a_2026-03-23_13:37:39
- If you update a file, update its `@version 2.4.0_874_e729b9a_2026-03-23_13:37:39
