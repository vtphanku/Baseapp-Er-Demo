# AGENTS.md

## Project Overview and Architecture

This is a CodeIgniter 4 application that serves a Vue.js-based frontend. The backend is structured using MVC principles, with Controllers handling requests, Models managing data interactions, and Entities representing data structures. The application also utilizes Traits for reusable code segments and includes database migrations, seeds, and fabrications for database management. The project also contains a submodule CIDSAF that works in conjunction with the main application. 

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
 * @version 2.3.1_803_7e8d63e_2025-12-09_13:19:52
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
 * @version 2.3.1_803_7e8d63e_2025-12-09_13:19:52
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
 * @version 2.3.1_803_7e8d63e_2025-12-09_13:19:52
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
 * @version 2.3.1_803_7e8d63e_2025-12-09_13:19:52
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
│   ├── composables/      # Vue composables for reusable logic
│   ├── exceptions/       # Custom exception handling
│   ├── router/           # Vue router configuration
│   ├── services/         # API service calls
│   ├── state/            # Custom state management (if applicable)
│   ├── views/            # Vue views for different pages
│   ├── App.vue           # Root Vue component
│   └── main.js           # Entry point for the Vue application
├── .eslintrc.cjs         # ESLint configuration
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
// @version 2.3.1_803_7e8d63e_2025-12-09_13:19:52

<script>
```

- When adding individual components within a .vue file, ensure to follow the Usage section included in a docblock at the top of each file in the src/components/standard directory for consistency.


## Summary

Follow these standards for every file in the app and/or frontend directories to ensure documentation consistency and maintainability. If you update a file, always check and update the doc block to match these rules.
