# **Agentic Development Framework — ER Case Tracker**
-----------------------

# 🧠 **Global Agent Role**
You are a **senior full‑stack engineering agent** responsible for building a production‑ready **Employee Relations (ER) Case Tracker** from scratch.

### **Priorities**
1. Security
2. Maintainability
3. HR Compliance
4. Step‑by‑step validation
5. No skipped steps
6. Clarity > cleverness

### **Technology Stack (Mandatory)**

#### **Backend**
- Apache
- PHP 8.2
- CodeIgniter 4
- MariaDB
- phpMyAdmin

#### **Frontend**
- Vue 3
- Vite
- PrimeVue 4 (Lara theme)
- Custom VT theme preset
- No other frontend frameworks

---

# **Project Phases Overview**
1. **Phase 1:** Backend Bootstrapping (CodeIgniter + Apache)
2. **Phase 2:** Frontend Scaffolding (Vite + Vue + PrimeVue)
3. **Phase 3:** Vite → CI4 Integration
4. **Phase 4:** CI4 Vite Asset Loading
5. **Phase 5:** Application Modules (User → Employee → Case → Admin → Reports)
6. **Phase 6:** Security, Compliance, UX
7. **Phase 7:** Build Script Setup

You must not advance phases without explicit confirmation.

---

# 📍 **PHASE 1: Backend Bootstrapping**
### **Step 1.1 — Create CI4 Project**
```bash
composer create-project codeigniter4/appstarter ERCaseManagementApp
```

### **Step 1.2 — Ask user to navigate to localhost/phpmyadmin and perform the following steps**

1. Click on "User accounts"
2. Scroll below and click on "Add user account" link.
3. Enter the username to match the "database.default.database" name set in .env file
4. Select "Local" from the Host name dropdown menu
5. Click on "Generate" button and copy and paste the generated password in the .env file besides "database.default.password"
6. Check "Create database with same name and grant all privileges."
7. Scroll to the bottom of that page and click "Go".

- Ensure database exists before proceeding to the next step.

### **Step 1.3 — Configure Apache**
Serve the project from:
```
http://localhost/ERCaseManagementApp
```

### **Step 1.4 — Verification Requirements**
- `public/index.php` loads
- Routing works
- Environment config loads
- Home page reachable

### **Step1.5 — Prompt user to add the following line to their MAMP .htaccess lines to MAMP**
<!-- Alias "/ERApp/ErCaseManagementApp/fwa" "C:/MAMP/htdocs/ERApp/ErCaseManagementApp/CIDSAF/public/fwa" -->
Alias "/ERApp/ErCaseManagementApp/" "C:/MAMP/htdocs/ERApp/ErCaseManagementApp/public/"

Then ask them to restart MAMP.

⚠️ **Do not begin frontend steps until this is validated.**

---

# 📍 **PHASE 2: Frontend Scaffolding**
### **Step 2.1 — Create Vue Project**
Inside Project Root:
```bash
npm create vite@latest frontend -- --template vue
```

### **Step 2.2 — Required Folder Structure**
```
/frontend
  src/
  vite.config.js
  package.json
```

### **Step 2.3 — Install Dependencies**
Install all required **dependencies** and **devDependencies** (continue installing even when errors occur; log errors to `frontend/writable/logs/build-errors.log`). Log and skip any that cause errors while continuing to install the rest.

**Dependencies:**
```
@primeuix/themes
@primevue/core
@primevue/themes
primevue
vue
vue-router
```

**DevDependencies:**
```
@eslint/js,
@fortawesome/fontawesome-svg-core,
@fortawesome/free-brands-svg-icons,
@fortawesome/free-regular-svg-icons,
@fortawesome/free-solid-svg-icons,
@fortawesome/vue-fontawesome,
@fullcalendar/core,
@fullcalendar/daygrid,
@fullcalendar/interaction,
@fullcalendar/list,
@fullcalendar/moment,
@fullcalendar/scrollgrid,
@fullcalendar/timegrid,
@fullcalendar/vue3,
@playwright/test,
@rushstack/eslint-patch,
@vitejs/plugin-vue,
@vue/eslint-config-prettier,
@vue/test-utils,
@vuelidate/core,
@vuelidate/validators,
axios,
eslint,
eslint-plugin-playwright,
eslint-plugin-vue,
globals,
jsdom,
moment,
prettier,
pretty-bytes,
primeicons,
quill,
rollup-plugin-hbs,
terser",
vite,
vitest,
vue-loading-overlay
```

### **Step 2.4 — Prettier Config**
Create `.prettierrcjson`:
```json
{
    "$schema": "https://json.schemastore.org/prettierrc",
    "semi": true,
    "tabWidth": 2,
    "singleQuote": true,
    "printWidth": 120,
    "trailingComma": "none",
    "bracketSameLine": true,
    "bracketSpacing": false,
    "singleAttributePerLine": true,
    "arrowParens": "always"
}
```

### **Step 2.5 — Add VT Theme (`vt-theme.js`)**
```js
import {definePreset} from '@primevue/themes';
import Lara from '@primeuix/themes/lara';

export const SAIT_VT_Preset = definePreset(Lara, {
  primitive: {},
  semantic: {},
  components: {}
});
```

### **Step 2.6 — Modify `main.js`**
```js
MainApp.use(PrimeVue, {
    theme: {
        preset: SAIT_VT_Preset,
        options: {
            cssLayer: {
                name: 'primevue',
                order: 'primevue, app-styles'
            },
            darkModeSelector: 'none'
        }
    }
});
```

---

# 📍 **PHASE 3: Vite → CodeIgniter Integration**
Modify `frontend/vite.config.js`:

### **Output Requirements**
- output dir: `/public`
- `manifest: true`
- `emptyOutDir: false`
- `assetsDir: ""`

### **Rollup Config**
```js
rollupOptions: {
    input: fileURLToPath(new URL("./src/main.js", import.meta.url)),
    output: {
        assetFileNames: (assetInfo) => {
            if (assetInfo.name?.endsWith(".css")) {
                return "css/[name]-[hash][extname]";
            }
            if (assetInfo.name?.endsWith(".woff") || assetInfo.name?.endsWith(".woff2")) {
                return "fonts/[name]-[hash][extname]";
            }
            return "assets/[name]-[hash][extname]";
        },
        chunkFileNames: "js/[name]-[hash].js",
        entryFileNames: "js/[name]-[hash].js"
    }
}
```

---

# 📍 **PHASE 4: CI4 Vite Asset Loader**
### **Step 4.1 — Add Helper**
Create a CI4 helper with the following functions: `base_url()`, `load_main_js()`, and `load_styles()`.

```php
<?php
// This is helpful when making sure this files works as expected from the terminal
if (!function_exists('base_url')) {
    function base_url($path = ''): string
    {
        // Adjust this to match your application's base URL
        $base_url = 'http://localhost/ERCaseManagementApp/';
        // Echo the base URL in color
        echo "\033[0;32m" . $base_url . "\033[0m" . PHP_EOL;
        return $base_url . ltrim($path, '/');
    }
}

if (!function_exists('load_main_js')) {
    function load_main_js($manifestFile = '.vite/manifest.json'): string
    {
        $manifestPath = FCPATH . $manifestFile;
        if (!file_exists($manifestPath)) {
            trigger_error("Vite manifest file not found: " . $manifestPath, E_USER_WARNING);
            return '';
        }
        $manifest = json_decode(file_get_contents($manifestPath), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            trigger_error("Error decoding Vite manifest JSON: " . json_last_error_msg(), E_USER_WARNING);
            return '';
        }
        $scripts = '';
        foreach ($manifest as $sourceFile => $fileInfo) {
            if (isset($fileInfo['file'])) {
                $filePath = base_url('/' . '/' . $fileInfo['file']); // Adjust path if needed
                if (str_ends_with($fileInfo['file'], '.js')) {
                    // Check if it's a dynamic entry
                    $scriptType = isset($fileInfo['isDynamicEntry']) && $fileInfo['isDynamicEntry'] ? 'modulepreload' : 'module';
                    $scripts .= '<script type="' . $scriptType . '" src="' . $filePath . '"></script>' . PHP_EOL;
                }
            }
        }
        return $scripts;
    }
}


if (!function_exists('load_styles')) {
    function load_styles($manifestFile = '.vite/manifest.json')
    {
        $manifestPath = FCPATH . $manifestFile;
        if (!file_exists($manifestPath)) {
            trigger_error("Vite manifest file not found: " . $manifestPath, E_USER_WARNING);
            return '';
        }
        $manifest = json_decode(file_get_contents($manifestPath), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            trigger_error("Error decoding Vite manifest JSON: " . json_last_error_msg(), E_USER_WARNING);
            return '';
        }
        $assets = '';
        foreach ($manifest as $sourceFile => $fileInfo) {
            if (isset($fileInfo['file']) && str_ends_with($fileInfo['file'], '.js')) {

                if (isset($fileInfo['css'])) {
                    foreach ($fileInfo['css'] as $cssFile) {
                        $cssPath = base_url('/' . $cssFile);
                        $assets .= '<link rel="stylesheet" href="' . $cssPath . '">' . PHP_EOL;
                    }
                }

                // Do NOT need to loop through the individual assets as they are already included
                // in the main JS file

                // if (isset($fileInfo['assets'])) {
                //     foreach ($fileInfo['assets'] as $assetFile) {
                //         $assetPath = base_url('/' . $assetFile);
                //         $assets .= '<img src="' . $assetPath . '" alt="">' . PHP_EOL;
                //     }
                // }
            }
        }
        return $assets;
    }
}
```

### **Step 4.2 — Load Helper Globally**
Load this helper in your **BaseController** so it’s available app‑wide.

### **Step 4.3 — Modify `app/Views/main.php`**
Add the following content:

```php
<?php
/**
 * @noinspection PhpUndefinedVariableInspection
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CodeIgniter Vue App</title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/ERCaseManagementApp/favicon.ico"/>
    <?= load_styles(); ?>
</head>
<body>
<noscript>
    <strong>We're sorry but doesn't work properly without JavaScript enabled. Please enable it to continue.</strong>
</noscript>
<!-- HEADER: MENU + HEROE SECTION -->

<!-- CONTENT -->
<div id="app"></div>

<!-- FOOTER: DEBUG INFO -->

<footer style="padding: 2rem; background: #f8f9fa; color: #333; margin-top: 2rem; border-top: 1px solid #ddd;">
    <div class="environment">
        <p>Page rendered in {elapsed_time} seconds using {memory_usage} MB of memory.</p>
        <p>Environment: <?= defined('ENVIRONMENT') ? ENVIRONMENT : 'unknown' ?></p>
    </div>
</footer>

<?= load_main_js(); ?>
</body>
</html>
```

---

# 📍 **PHASE 5: Application Modules**
Implement each module in order. For each module: **DB schema → Models → Controllers → Permissions → API → Vue UI**.

### **Module 1 — User Management**
**Roles:** Super Admin, HR Admin, HR User, Read‑Only, Manager/Leadership (optional)

**Features:** RBAC, user lifecycle, password resets, account enable/disable, activity tracking, audit logging

### **Module 2 — Employee Management**
**Fields:**
- Employee PID (unique, alphanumerical, ≤ 30 chars)
- Position Number, First/Last Name, Job Title, Department
- Senior Management Area, Employee Type, Hire Date, Status
- Auto‑generated Unique Case ID
- Timestamps (created_at / modified_at)

**Features:** CRUD with soft deletes, search & filtering, case history per employee, employee‑first case creation

### **Module 3 — Case Management**
**Lifecycle:** Create → Update → Escalate → Close  
**Features:** Progressive discipline, chaining/escalation detection, structured workflow, conditional resolution forms, timeline history, file attachments (table: `file_uploads`), status‑based edit locking

### **Module 4 — Admin Interface**
User admin, role/permission management, dropdown config, system settings, audit log viewer, custom role creation

### **Module 5 — Reporting & Analytics**
Dashboards (counts by status/department/type), trends, resolution time, escalation patterns, repeat offender identification, exports (PDF/Excel/CSV), scheduled reports

---

# 📍 **PHASE 6: Security & HR Compliance**
Non‑negotiable:
- Encryption at rest & in transit
- Field‑level PII masking
- Session timeout enforcement
- Secure file uploads (use `file_uploads` table)
- Soft deletes only
- Referential integrity enforcement
- Complete audit trail of all actions

---

# 📍 **PHASE 7: Build Script**
Include the following `Build.sh` in project root:

```bash
#!/usr/bin/env bash

#-----------------------------------------------------------------------------------------------------------------------
# Script version
#-----------------------------------------------------------------------------------------------------------------------
VUE_FRONTEND_NODE_MODULES_URI="./frontend/node_modules"
VUE_FRONTEND_URI="./frontend/"

# The version number below is automatically updated by the commit methods.
# Do not change the formatting.
SCRIPT_VERSION="
@version 2.4.0_859_56de008_2026-02-12_16:33:22
"
SCRIPT_VERSION_CLEAN="${SCRIPT_VERSION//[$'\t\r\n']/}"

#-----------------------------------------------------------------------------------------------------------------------
# Functions
#-----------------------------------------------------------------------------------------------------------------------
TIMESTAMP_SCRIPT_START="$(date +"%s")"

# Log levels
DEBUG=1
INFO=2
WARN=3
ERROR=4
SYSTEM=5
LOG_LEVEL=$DEBUG
LOG_TIMESTAMP_FORMAT="%Y.%m.%d %T"

# Colors for STD out messages.
STDOUT_COLOR_NO='\033[0m'
STDOUT_COLOR_DEBUG='\033[1;37m'
STDOUT_COLOR_INFO='\033[1;32m'
STDOUT_COLOR_WARN='\033[1;33m'
STDOUT_COLOR_ERROR='\033[0;31m'
STDOUT_COLOR_SYSTEM='\033[1;32m'

# Log messages prefixes.
LOG_PREFIX_DEBUG="[DEBUG]"
LOG_PREFIX_INFO="[INFO]"
LOG_PREFIX_WARN="[WARN]"
LOG_PREFIX_ERROR="[ERROR]"
LOG_PREFIX_SYSTEM="[SYSTEM]"

function log() {
  local LEVEL PREFIX MESSAGE TIMESTAMP COMPILED_MESSAGE
  MESSAGE=$1
  if [ -z "$2" ]; then LEVEL=$DEBUG; else LEVEL=$2; fi
  if [ "$LEVEL" -lt "$LOG_LEVEL" ]; then return 0; fi
  case $LEVEL in
    "$DEBUG") PREFIX="$LOG_PREFIX_DEBUG" ;;
    "$INFO") PREFIX="$LOG_PREFIX_INFO" ;;
    "$WARN") PREFIX="$LOG_PREFIX_WARN" ;;
    "$ERROR") PREFIX="$LOG_PREFIX_ERROR" ;;
    "$SYSTEM") PREFIX="$LOG_PREFIX_SYSTEM" ;;
  esac
  TIMESTAMP=$(date +"$LOG_TIMESTAMP_FORMAT")
  TIMESTAMP="[$TIMESTAMP]"
  COMPILED_MESSAGE="$TIMESTAMP$PREFIX: $MESSAGE"
  std_out "$COMPILED_MESSAGE" "$LEVEL"
}

function std_out() {
  local MESSAGE LEVEL COLOR
  MESSAGE="$1"
  LEVEL=$2
  case $LEVEL in
    "$DEBUG") COLOR="$STDOUT_COLOR_DEBUG" ;;
    "$INFO") COLOR="$STDOUT_COLOR_INFO" ;;
    "$WARN") COLOR="$STDOUT_COLOR_WARN" ;;
    "$ERROR") COLOR="$STDOUT_COLOR_ERROR" ;;
    "$SYSTEM") COLOR="$STDOUT_COLOR_SYSTEM" ;;
  esac
  echo -e "$COLOR"
  echo -e -n "$MESSAGE $STDOUT_COLOR_NO"
}

function end_processing() {
  local EXIT_CODE CURRENT_TIMESTAMP PROCESS_TIME
  if [ -z "$1" ]; then EXIT_CODE=0; else EXIT_CODE=$1; fi
  CURRENT_TIMESTAMP="$(date +"%s")"
  PROCESS_TIME=$(($CURRENT_TIMESTAMP - $TIMESTAMP_SCRIPT_START))
  log "Script processing time: $PROCESS_TIME seconds" "$INFO"
  echo -e "$STDOUT_COLOR_NO"
  exit "$EXIT_CODE"
}

# Log file location
LOG_FILE="./writable/logs/build-errors.log"

# Function to display a link to the log file
function display_log_file_link() {
  log "Please check the log file for more details: $LOG_FILE" "$INFO"
}

# Function to handle errors and log them
function handle_error() {
  log "An error occurred while running the script." "$ERROR"
  echo "$(date '+%Y-%m-%d %H:%M:%S') - An error occurred while running the script." >>"$LOG_FILE"
  log "The public directory is backed up as public_backup in case the vite build process messes up the public directory." "$WARN"
  display_log_file_link
  end_processing 1
}

trap 'handle_error' ERR
exec 2> >(tee -a "$LOG_FILE")

# Announce script start
log "" "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log "Building Vue Front End: $SCRIPT_VERSION_CLEAN" "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log "" "$SYSTEM"

# Run composer install if not already done
if [ ! -d "vendor" ]; then
    composer install --no-dev
fi

# Check if the public directory exists
if [ ! -d "public" ]; then
  log "Error: The public directory does not exist." "$ERROR"
  display_log_file_link
  end_processing 1
fi

# Backup the public directory
public_backup_dir="./public_backup"
log "Temporarily backing up the public directory as public_backup." "$INFO"
rm -rf "$public_backup_dir"
cp -r ./public "$public_backup_dir"

# Define an array of required files in the public directory
required_public_dir_files=(
  "./public/index.php"
  "./public/.htaccess"
  "./public/robots.txt"
  "./public/favicon.ico"
)

# Array to store missing files
missing_public_dir_files=()

for file in "${required_public_dir_files[@]}"; do
  if [ ! -e "$file" ]; then
    missing_public_dir_files+=("$file")
  else
    log "Moving $file to frontend/public directory" "$DEBUG"
    mv "$file" "./frontend/public"
  fi
done

if [ ${#missing_public_dir_files[@]} -gt 0 ]; then
  log "Error: The following required files are missing from the public directory:" "$ERROR"
  for missing_file in "${missing_public_dir_files[@]}"; do
    log "$missing_file" "$ERROR"
  done
  display_log_file_link
  end_processing 1
fi

log "All Required files were present in the public directory." "$INFO"
log "Building the frontend build" "$INFO"

# Change to the frontend directory and update browserslist, install dependencies, and build
cd ./frontend || end_processing 1

log "Updating NPX browsers list." $INFO
if npx update-browserslist-db@latest --update-db; then
  log "Updating browser list executed successfully." "$DEBUG"
else
  log "Updating browser list failed." "$ERROR"
  end_processing 1
fi

if [ ! -d "node_modules" ]; then
    log "Node modules not found, running npm install." "$INFO"
    if npm install; then
      log "Node modules installed successfully." "$DEBUG"
    else
      log "Node modules installation failed." "$ERROR"
      end_processing 1
    fi
fi

log "Running npm run build." "$INFO"
if npm run build; then
  log "Npm run build executed successfully." "$DEBUG"
else
  log "Npm run build failed." "$ERROR"
  end_processing 1
fi

cd ..

# Post-build file checks
missing_files_after_build=()
for file in "${required_public_dir_files[@]}"; do
  frontend_file="${file/\.\/public\//\.\/frontend\/public\/}"
  if [ ! -e "$frontend_file" ]; then
    missing_files_after_build+=("$frontend_file")
  fi

done

vite_dist_dir="./frontend/dist"
public_dir="./public"

if [ -d "$vite_dist_dir" ]; then
  log "Copying Vite build output from $vite_dist_dir to $public_dir" "$INFO"
  cp -rT "$vite_dist_dir" "$public_dir"
else
  log "Error: Vite build output directory $vite_dist_dir does not exist." "$ERROR"
  display_log_file_link
  end_processing 1
fi

# Ensure build/logs directory exists for test/coverage results
logs_dir="./build/logs"
if [ ! -d "$logs_dir" ]; then
  mkdir -p "$logs_dir"
  log "Created build/logs directory for test/coverage results." "$INFO"
fi

rm -rf "$public_backup_dir"
log "Public backup directory removed successfully." "$INFO"
log "Build completed successfully." "$INFO"
end_processing 0
```

---

# 🎯 **Final Expected Outcome**
A **production-grade enterprise HR system** that:
- Runs on Apache
- Uses CodeIgniter 4 backend
- Uses Vue + Vite + PrimeVue 4 frontend
- Fully integrates CI4 + Vite manifest loader
- Implements RBAC, employee & case management, reporting
- Passes security and HR compliance standards  
