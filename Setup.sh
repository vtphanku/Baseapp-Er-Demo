#!/usr/bin/env bash

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Script version
# Do not change this section. The GIT pre-commit will keep the script version up to date.
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

# The version number below is automatically updated by the commit methods.
# Do not change the formatting.
SCRIPT_VERSION="
@version 1.5.2_194_522564f_2024-04-24_11:58:18
"

# Removing white spaces.
SCRIPT_VERSION_CLEAN="${SCRIPT_VERSION//[$'\t\r\n']/}"

# Define what the environment file name.
ENV_FILENAME=".env"

# Defines the app sub directory file.
APP_SUB_DIRECTORY_FILE="./.appsubdirectory"
APP_GIT_SUBMODULES_FILE="./.gitmodules"
PUBLIC_HTACCESS_DIRECTORY="./public/"
PUBLIC_HTACCESS_FILE="$PUBLIC_HTACCESS_DIRECTORY.htaccess.org"

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Constants
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

# Setting OS constants.
OS_LINUX_GNU=1
OS_MAC=2
OS_CYGWIN=3
OS_MSYS=4
OS_WIN32=5
OS_BSD=6

# Setting `sed` version constants.
SED_BSD=1
SED_GNU=2

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Functions
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

# Determines the OS for changing the `sed` commands as needed.
# @return integer One of the OS constants.
#
function get_OS() {
  if [[ "$OSTYPE" == "linux-gnu" ]]; then
    # Linux
    echo "$OS_LINUX_GNU"
  elif [[ "$OSTYPE" == "darwin"* ]]; then
    # Mac OSX
    echo "$OS_MAC"
  elif [[ "$OSTYPE" == "cygwin" ]]; then
    # POSIX compatibility layer and Linux environment emulation for Windows
    echo "$OS_CYGWIN"
  elif [[ "$OSTYPE" == "msys" ]]; then
    # Lightweight shell and GNU utilities compiled for Windows (part of MinGW)
    echo "$OS_MSYS"
  elif [[ "$OSTYPE" == "win32" ]]; then
    # I'm not sure this can happen.
    echo "$OS_WIN32"
  elif [[ "$OSTYPE" == "freebsd"* ]]; then
    # BSD
    echo "$OS_BSD"
  else
    # Unknown.
    exit 1
  fi
}

# Returns the version of `sed` that should be used based on the OS.
# @return integer One of the `sed` version constants.
#
function get_sed_version() {
  case $(get_OS) in

  "$OS_MAC" | "$OS_BSD")
    echo "$SED_BSD"
    ;;

  "$OS_CYGWIN" | "$OS_MSYS" | "$OS_LINUX_GNU" | "$OS_WIN32")
    echo "$SED_GNU"
    ;;

  esac
}

# Executes the update based on the OS the script is currently executing within.
# This function is needed due to the differences in the `sed` command between different OSs.
# Arguments:
#   $1: The needle.
#   $2: The replacement.
#   $3: The file in which the version is to be injected/updated by `sed`.
#
function exe_sed() {
  local NEEDLE="$1"
  local REPLACEMENT="$2"
  local FILE="$3"

  case $(get_sed_version) in

  "$SED_BSD")
    sed -i "" "s;$NEEDLE;$REPLACEMENT;g" "$FILE"
    ;;

  "$SED_GNU")
    sed -bi "s;$NEEDLE;$REPLACEMENT;g" "$FILE"
    ;;

  esac

  # shellcheck disable=SC2181
  if [ $? -eq 0 ]; then
    log "File updated successfully." "$INFO"
  else
    log "File update failed." "$ERROR"
    end_processing 1
  fi

}

# Capturing timestamp to identify how long the script is taking to run.
TIMESTAMP_SCRIPT_START="$(date +"%s")"

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Logging/STD out Configurations
# Do not change the below section.
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

# Log levels
DEBUG=1
INFO=2
WARN=3
ERROR=4
SYSTEM=5

# Current logging level
LOG_LEVEL=$DEBUG

# The prefix for a log line in the log file.
LOG_TIMESTAMP_FORMAT="%Y.%m.%d %T"

# Colors for STD out messages.
STDOUT_COLOR_NO='\033[0m'        # No color
STDOUT_COLOR_DEBUG='\033[1;37m'  # White
STDOUT_COLOR_INFO='\033[1;32m'   # Green
STDOUT_COLOR_WARN='\033[1;33m'   # Yellow
STDOUT_COLOR_ERROR='\033[0;31m'  # Red
STDOUT_COLOR_SYSTEM='\033[1;32m' # Green

# Log messages prefixes.
LOG_PREFIX_DEBUG="[DEBUG]"
LOG_PREFIX_INFO="[INFO]"
LOG_PREFIX_WARN="[WARN]"
LOG_PREFIX_ERROR="[ERROR]"
LOG_PREFIX_SYSTEM="[SYSTEM]"

# -----------
# Places a line of text in the log file.
# @param $1 Message
# @Param $2 Level
function log() {
  # Declaring variables.
  local LEVEL
  local PREFIX
  local MESSAGE
  local TIMESTAMP
  local COMPILED_MESSAGE

  MESSAGE=$1

  # Checking for presence of log level.
  if [ -z "$2" ]; then
    LEVEL=$DEBUG
  else
    LEVEL=$2
  fi

  # Is the level being requested to be log less than the current log level?
  if [ "$LEVEL" -lt "$LOG_LEVEL" ]; then
    # Do not log this message;
    return 0
  fi

  # Determining which prefix to use for the log message.
  case $LEVEL in
  "$DEBUG")
    PREFIX="$LOG_PREFIX_DEBUG"
    ;;

  "$INFO")
    PREFIX="$LOG_PREFIX_INFO"
    ;;

  "$WARN")
    PREFIX="$LOG_PREFIX_WARN"
    ;;

  "$ERROR")
    PREFIX="$LOG_PREFIX_ERROR"
    ;;

  "$SYSTEM")
    PREFIX="$LOG_PREFIX_SYSTEM"
    ;;
  esac

  # Generating the timestamp.
  TIMESTAMP=$(date +"$LOG_TIMESTAMP_FORMAT")
  TIMESTAMP="[$TIMESTAMP]"

  # Compiling the message.
  COMPILED_MESSAGE="$TIMESTAMP$PREFIX: $MESSAGE"

  # Passing message off to std out function to display in standard out.
  std_out "$COMPILED_MESSAGE" "$LEVEL"
} # End log

# -----------
# Prints out a message out to STD out with the specified level.
# @param $1 Message
# @Param $2 Level
function std_out() {
  local MESSAGE
  local LEVEL
  local COLOR

  MESSAGE="$1"
  LEVEL=$2
  COLOR=""

  case $LEVEL in
  "$DEBUG")
    COLOR="$STDOUT_COLOR_DEBUG"
    ;;

  "$INFO")
    COLOR="$STDOUT_COLOR_INFO"
    ;;

  "$WARN")
    COLOR="$STDOUT_COLOR_WARN"
    ;;

  "$ERROR")
    COLOR="$STDOUT_COLOR_ERROR"
    ;;

  "$SYSTEM")
    COLOR="$STDOUT_COLOR_SYSTEM"
    ;;
  esac

  echo -e "$COLOR"
  echo -e -n "$MESSAGE $STDOUT_COLOR_NO"
} # End std_out

# -----------
# Exits the script while emitting the specified exit code.
# @param $1 Exit code.
function end_processing() {
  local EXIT_CODE
  local CURRENT_TIMESTAMP
  local PROCESS_TIME

  # Checking for presence of log level.
  if [ -z "$1" ]; then
    EXIT_CODE=0
  else
    EXIT_CODE=$1
  fi

  CURRENT_TIMESTAMP="$(date +"%s")"
  # shellcheck disable=SC2004
  PROCESS_TIME=$(($CURRENT_TIMESTAMP - $TIMESTAMP_SCRIPT_START))

  log "Script processing time: $PROCESS_TIME seconds" "$INFO"

  echo -e "$STDOUT_COLOR_NO"
  exit "$EXIT_CODE"
} # End end_processing

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Variables
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

IS_LOCAL_DEVELOPMENT_ENVIRONMENT=0
CAS_DEVELOPER_PID=""
CI_ENVIRONMENT="production"
BASE_URL=""
DATABASE_HOST="localhost"
DATABASE_USER=""
DATABASE_PASSWORD=""
APP_SUB_DIRECTORY=""
COOKIE_DOMAIN=""
COOKIE_PATH=""
# VALID_SUB_DIRECTORY=0

# IS_USING_TLS=1
SET_UP_ENVIRONMENT_FILE=0
APP_USES_DATABASE=0
APPLICATION_LOG_LEVEL=4

IS_SPA=0
INSTALL_NODE_MODULES=0
BUILD_FRONT_END=0
RUN_DATABASE_MIGRATIONS=0

ACTIVATE_GIT_HOOKS_AUTO_VERSION=0

# Handles setting up the env file.
function env_questions() {
  SET_UP_ENVIRONMENT_FILE=1
  log "Setting up ENV" "$WARN"
  log "Select the application environment mode." "$INFO"
  echo -e ""
  PS3="Please select: "
  select OPT in production development quit; do

    case $OPT in
    production)
      log "Production mode selected." "$INFO"
      CI_ENVIRONMENT="production"
      break
      ;;
    development)
      log "Development mode selected." "$INFO"
      CI_ENVIRONMENT="development"
      break
      ;;
    quit)
      log "Terminating process" "$ERROR"
      end_processing 1
      ;;
    *)
      log "Invalid selection!" "$ERROR"
      ;;
    esac
  done

  while :; do
    log "Please provide the base URL for the application." "$INFO"
    log "NOTE: Must include a trailing slash on the end of this base URL." "$INFO"
    log "Example: 'http://localhost/<project>/'" "$INFO"
    echo -e ""
    read -erp "Please enter the base URL: " BASE_URL

    if [[ ! "$BASE_URL" =~ ^https?://.*/$ ]]; then
      log "Invalid base url." "$ERROR"
    else
      break
    fi
  done

  while :; do
    read -erp "Please provide the domain for the application's cookie: " COOKIE_DOMAIN

    if [[ -z "$COOKIE_DOMAIN" ]]; then
      log "Invalid cookie domain." "$ERROR"
    else
      break
    fi
  done

  while :; do
    read -erp "Please provide the path for the cookie: " COOKIE_PATH

    if [[ ! "$COOKIE_PATH" =~ ^/.*$ ]]; then
      log "Invalid cookie path." "$ERROR"
    else
      break
    fi
  done

  log "Is the application running in a local development environment?." "$INFO"
  echo -e ""
  PS3="Please select: "
  select OPT in Yes No quit; do

    case $OPT in
    Yes)
      log "Local development environment indicated." "$INFO"
      IS_LOCAL_DEVELOPMENT_ENVIRONMENT=1
      break
      ;;
    No)
      log "Disabling local development environment." "$INFO"
      IS_LOCAL_DEVELOPMENT_ENVIRONMENT=0
      break
      ;;
    quit)
      log "Terminating process" "$ERROR"
      end_processing 1
      ;;
    *)
      log "Invalid selection!" "$ERROR"
      ;;
    esac
  done

  if [[ "$IS_LOCAL_DEVELOPMENT_ENVIRONMENT" == 1 ]]; then
    log "Local development environment is active." "$WARN"
    echo -e ""

    while :; do
      read -erp "Please provide your VT PID for CAS in local development environment: " CAS_DEVELOPER_PID

      if [[ -z "$CAS_DEVELOPER_PID" ]]; then
        log "Invalid PID." "$ERROR"
      else
        break
      fi
    done
  fi

  log "Does the application require a database connection?." "$INFO"
  echo -e ""
  PS3="Please select: "
  select OPT in Yes No quit; do

    case $OPT in
    Yes)
      log "Using database." "$INFO"
      APP_USES_DATABASE=1
      break
      ;;
    No)
      log "No database required." "$INFO"
      APP_USES_DATABASE=0
      break
      ;;
    quit)
      log "Terminating process" "$ERROR"
      end_processing 1
      ;;
    *)
      log "Invalid selection!" "$ERROR"
      ;;
    esac
  done

  if [[ "$APP_USES_DATABASE" == 1 ]]; then
    log "Application requires database connection." "$INFO"
    echo -e ""

    while :; do
      read -erp "Please provide the hostname for the database. (Default: localhost): " TEMP_DATABASE_HOST

      if [[ -z "$TEMP_DATABASE_HOST" ]]; then
        log "Defaulting to localhost." "$INFO"
      else
        log "Setting database host to $TEMP_DATABASE_HOST" "$INFO"
        DATABASE_HOST="$TEMP_DATABASE_HOST"
      fi
      break
    done

    while :; do
      log "Please provide the user name for the database." "$INFO"
      log "NOTE: It is assumed the database user name and the name of the database are the same." "$INFO"
      echo -e ""

      read -erp "Database user name: " DATABASE_USER

      if [[ -z "$DATABASE_USER" ]]; then
        log "Invalid database user name and database name." "$ERROR"
      else
        log "Setting database user name and database name to $DATABASE_USER" "$INFO"
        break
      fi
    done

    while :; do
      echo -e ""
      read -erp "Please provide the password for the database user: " DATABASE_PASSWORD

      if [[ -z "$DATABASE_PASSWORD" ]]; then
        log "Invalid database password" "$ERROR"
      else
        log "Setting database password to $DATABASE_PASSWORD" "$INFO"
        break
      fi
    done

    log "Should database migrations and seeds be executed?" "$INFO"
    echo -e ""
    PS3="Please select: "
    select OPT in Yes No quit; do

      case $OPT in
      Yes)
        log "Database migrations and seeds will be executed." "$INFO"
        RUN_DATABASE_MIGRATIONS=1
        break
        ;;
      No)
        log "Database migrations and seeds will not be executed." "$INFO"
        RUN_DATABASE_MIGRATIONS=0
        break
        ;;
      quit)
        log "Terminating process" "$ERROR"
        end_processing 1
        ;;
      *)
        log "Invalid selection!" "$ERROR"
        ;;
      esac
    done
  fi

  log "Select the application's log threshold?." "$INFO"
  echo -e ""
  PS3="Please select: "
  select OPT in Emergency Alert Critical Error Warning Notice Info Debug quit; do

    case $OPT in
    Emergency | Alert | Critical | Error | Warning | Notice | Info | Debug)
      log "Setting log threshold to $OPT." "$INFO"
      APPLICATION_LOG_LEVEL="$REPLY"
      break
      ;;
    quit)
      log "Terminating process" "$ERROR"
      end_processing 1
      ;;
    *)
      log "Invalid selection!" "$ERROR"
      ;;
    esac
  done

  log "It the application SPA?" "$INFO"
  echo -e ""
  PS3="Please select: "
  select OPT in Yes No quit; do

    case $OPT in
    Yes)
      log "Database migrations will be executed." "$INFO"
      IS_SPA=1
      break
      ;;
    No)
      log "Database migrations will not be executed." "$INFO"
      IS_SPA=0
      break
      ;;
    quit)
      log "Terminating process" "$ERROR"
      end_processing 1
      ;;
    *)
      log "Invalid selection!" "$ERROR"
      ;;
    esac
  done

  if [[ "$IS_SPA" == 1 ]]; then
    log "Install Node modules?" "$INFO"
    echo -e ""
    PS3="Please select: "
    select OPT in Yes No quit; do

      case $OPT in
      Yes)
        log "Node modules will be installed." "$INFO"
        INSTALL_NODE_MODULES=1
        break
        ;;
      No)
        log "Node modules will not be installed." "$INFO"
        INSTALL_NODE_MODULES=0
        break
        ;;
      quit)
        log "Terminating process" "$ERROR"
        end_processing 1
        ;;
      *)
        log "Invalid selection!" "$ERROR"
        ;;
      esac
    done
  fi

  if [[ "$INSTALL_NODE_MODULES" == 1 ]]; then
    log "Build front end after node modules install?" "$INFO"
    echo -e ""
    PS3="Please select: "
    select OPT in Yes No quit; do

      case $OPT in
      Yes)
        log "Front end will be built after node modules are installed." "$INFO"
        BUILD_FRONT_END=1
        break
        ;;
      No)
        log "Front end will not be built after node modules are installed." "$INFO"
        BUILD_FRONT_END=0
        break
        ;;
      quit)
        log "Terminating process" "$ERROR"
        end_processing 1
        ;;
      *)
        log "Invalid selection!" "$ERROR"
        ;;
      esac
    done
  fi
}

# Handles setting up the .env file for the application.
function process_env_file() {
  local ORG_ENV_FILE="./env"
  local ENV_FILE="./.env"

  log "Processing env file." "$INFO"
  log "Creating .env from env." "$DEBUG"

  if cp "$ORG_ENV_FILE" "$ENV_FILE"; then
    log ".Env file created successfully." "$DEBUG"
  else
    log ".Env file creation failed." "$ERROR"
    end_processing 1
  fi

  log "Setting CI_ENVIRONMENT." "$DEBUG"

  if exe_sed "# CI_ENVIRONMENT = production" "CI_ENVIRONMENT = $CI_ENVIRONMENT" "$ENV_FILE"; then
    log "CI_ENVIRONMENT set in $ENV_FILE." "$DEBUG"
  else
    log "CI_ENVIRONMENT set failed in $ENV_FILE." "$ERROR"
    end_processing 1
  fi

  if exe_sed "# app.baseURL = ''" "app.baseURL = '$BASE_URL'" "$ENV_FILE"; then
    log "app.baseURL set in $ENV_FILE." "$DEBUG"
  else
    log "app.baseURL set failed in $ENV_FILE." "$ERROR"
    end_processing 1
  fi

  if [[ "$APP_USES_DATABASE" == 1 ]]; then
    if exe_sed "# database.default.hostname = localhost" "database.default.hostname = $DATABASE_HOST" "$ENV_FILE"; then
      log "database.default.hostname set in $ENV_FILE." "$DEBUG"
    else
      log "database.default.hostname set failed in $ENV_FILE." "$ERROR"
      end_processing 1
    fi

    if exe_sed "# database.default.database = ci4" "database.default.database = $DATABASE_USER" "$ENV_FILE"; then
      log "database.default.database set in $ENV_FILE." "$DEBUG"
    else
      log "database.default.database set failed in $ENV_FILE." "$ERROR"
      end_processing 1
    fi

    if exe_sed "# database.default.username = root" "database.default.username = $DATABASE_USER" "$ENV_FILE"; then
      log "database.default.username set in $ENV_FILE." "$DEBUG"
    else
      log "database.default.username set failed in $ENV_FILE." "$ERROR"
      end_processing 1
    fi

    if exe_sed "# database.default.password = root" "database.default.password = $DATABASE_PASSWORD" "$ENV_FILE"; then
      log "database.default.password set in $ENV_FILE." "$DEBUG"
    else
      log "database.default.password set failed in $ENV_FILE." "$ERROR"
      end_processing 1
    fi
  fi

  if exe_sed "# cookie.domain = ''" "cookie.domain = '$COOKIE_DOMAIN'" "$ENV_FILE"; then
    log "cookie.domain set in $ENV_FILE." "$DEBUG"
  else
    log "cookie.domain set failed in $ENV_FILE." "$ERROR"
    end_processing 1
  fi

  if exe_sed "# cookie.path = '/'" "cookie.path = '$COOKIE_PATH'" "$ENV_FILE"; then
    log "cookie.path set in $ENV_FILE." "$DEBUG"
  else
    log "cookie.path set failed in $ENV_FILE." "$ERROR"
    end_processing 1
  fi

  if [[ "$IS_LOCAL_DEVELOPMENT_ENVIRONMENT" == 1 ]]; then
    exe_sed "# cookie.secure = true" "cookie.secure = false" "$ENV_FILE"
  else
    exe_sed "# cookie.secure = true" "cookie.secure = true" "$ENV_FILE"
  fi

  # shellcheck disable=SC2181
  if [ $? -eq 0 ]; then
    log "cookie.secure set in $ENV_FILE." "$DEBUG"
  else
    log "cookie.secure set failed in $ENV_FILE." "$ERROR"
    end_processing 1
  fi

  if exe_sed "# cookie.httponly = true" "cookie.httponly = true" "$ENV_FILE"; then
    log "cookie.httponly set in $ENV_FILE." "$DEBUG"
  else
    log "cookie.httponly set failed in $ENV_FILE." "$ERROR"
    end_processing 1
  fi

  if exe_sed "# security.tokenName = 'csrf_token_name'" "security.tokenName = 'csrf_$DATABASE_USER'" "$ENV_FILE"; then
      log "security.tokenName set in $ENV_FILE." "$DEBUG"
    else
      log "security.tokenName set failed in $ENV_FILE." "$ERROR"
      end_processing 1
  fi

  if exe_sed "# security.tokenName = 'csrf_token_name'" "security.tokenName = 'csrf_$DATABASE_USER'" "$ENV_FILE"; then
        log "security.tokenName set in $ENV_FILE." "$DEBUG"
      else
        log "security.tokenName set failed in $ENV_FILE." "$ERROR"
        end_processing 1
    fi

  if exe_sed "# security.cookieName = 'csrf_cookie_name'" "security.cookieName = 'csrf_$DATABASE_USER'" "$ENV_FILE"; then
    log "security.cookieName set in $ENV_FILE." "$DEBUG"
  else
    log "security.cookieName set failed in $ENV_FILE." "$ERROR"
    end_processing 1
  fi

  if [[ "$IS_LOCAL_DEVELOPMENT_ENVIRONMENT" == 1 ]]; then
    if exe_sed "cas.developer.pid = NULL" "cas.developer.pid = $CAS_DEVELOPER_PID" "$ENV_FILE"; then
      log "cas.developer.pid set in $ENV_FILE." "$DEBUG"
    else
      log "cas.developer.pid set failed in $ENV_FILE." "$ERROR"
      end_processing 1
    fi
  fi

  log ".env file has been generated." "$INFO"
}

# Handles pulling the submodules.
function install_submodules() {
  log "Pulling submodules" "$INFO"

  if [[ ! -f "$APP_GIT_SUBMODULES_FILE" ]]; then
    log "No GIT submodules file detected." "$ERROR"
    end_processing 1
  fi

  if git submodule update --init --recursive --remote; then
    log "Submodules pulled successfully." "$INFO"
  else
    log "Pulling submodules failed." "$ERROR"
    end_processing 1
  fi
}

# Handles updating the .htaccess file in the CIDSAF public folder.
function process_public_htaccess() {
  log "Creating .htaccess from original." "$DEBUG"

  # Removing .org from the file name.
  local TEMP_NAME=${PUBLIC_HTACCESS_FILE%.org}
  local FINAL_NAME=${TEMP_NAME##*/}

  if [[ ! -f "$PUBLIC_HTACCESS_FILE" ]]; then
    log "File could not be located." "$ERROR"
    end_processing 1
  fi

  if cp "$PUBLIC_HTACCESS_FILE" "$PUBLIC_HTACCESS_DIRECTORY$FINAL_NAME"; then
    log "File created successful." "$DEBUG"
  else
    log "File creation failed." "$ERROR"
    end_processing 1
  fi

  log "Htaccess file has been created." "$DEBUG"
  log "Modifying htaccess file." "$DEBUG"

  if [[ "$APP_SUB_DIRECTORY" =~ ^/$ ]]; then
    # Configuration has indicated that there is no subdirectory being used for the application.
    exe_sed "	RewriteBase /baseapp/" " # RewriteBase /baseapp/" "$PUBLIC_HTACCESS_DIRECTORY$FINAL_NAME"
  else
    exe_sed "	RewriteBase /baseapp/" "	RewriteBase $APP_SUB_DIRECTORY" "$PUBLIC_HTACCESS_DIRECTORY$FINAL_NAME"
  fi

  log "./public/.htaccess updated." "$INFO"
}

# Handles executing the database migrations and seeds.
function run_database_migrations() {
  log "Executing database migrations and seeds." "$INFO"

  if [[ ! -x ./InitializeDB.sh ]]; then
    log "InitializeDB is not executable. Attempting to change mode." "$DEBUG"

    if ! chmod 775 ./InitializeDB.sh; then
      log "InitializeDB mode could not be changed to executable mode." "$ERROR"
      end_processing 1
    fi
  fi

  if ./InitializeDB.sh; then
    log "Database migrations and seeds have executed." "$DEBUG"
  else
    log "Database migrations and seeds failed." "$ERROR"
    end_processing 1
  fi

  log "Database migrations and seeds have been executed." "$INFO"
}

# Handles installing the node modules for the front end building.
function install_node_modules() {
  log "Executing node modules install." "$INFO"

  (
    if ! cd ./frontend; then
      log "CD failed." "$ERROR"
      end_processing 1
    fi

    if npm install; then
      log "Node modules installed successfully." "$DEBUG"
    else
      log "Node module installation failed." "$ERROR"
      end_processing 1
    fi
  )

  log "Node modules have been installed." "$INFO"
}

# Handles building the front end.
function build_front_end() {
  log "Executing building the front end." "$INFO"

  if ! ./Build.sh; then
    log "Front end build failed." "$ERROR"
    end_processing 1
  fi
  
  log "Front end built." "$INFO"
}

# Handles asking if git hooks auto version should be activated.
function auto_version_question() {
  log "Activate git hooks auto version?" "$WARN"
  echo -e ""
  PS3="Please select: "
  select OPT in yes no quit; do

    case $OPT in
    yes)
      log "Git hooks auto version will be activated." "$INFO"
      ACTIVATE_GIT_HOOKS_AUTO_VERSION=1
      break
      ;;
    no)
      log "Git hooks auto version will not be activated." "$INFO"
      ACTIVATE_GIT_HOOKS_AUTO_VERSION=0
      break
      ;;
    quit)
      log "Terminating process" "$ERROR"
      end_processing 1
      ;;
    *)
      log "Invalid selection!" "$ERROR"
      ;;
    esac
  done
}

# Handles activating the Git auto version hook.
function activate_auto_version() {
  log "Activating git hooks auto version." "$INFO"
  if git config core.hooksPath ./.githooks; then
    log "Git hooks auto version activated." "$DEBUG"
  else
    log "Activation of Git hooks auto version failed." "$ERROR"
    end_processing 1
  fi
}

function generate_httpd_conf_aliases_file() {
  local HTTP_CONF_ALIAS_FILE="./httpd_conf_aliases.txt"
  local APP_DIRECTORY=${APP_SUB_DIRECTORY%/}

  # Fetching the real project absolute path based on OS.
  local REAL_PROJECT_PATH
  REAL_PROJECT_PATH=$(
    (
      case $(get_OS) in

      "$OS_MAC" | "$OS_BSD" | "$OS_LINUX_GNU")
        pwd
        ;;

      "$OS_CYGWIN" | "$OS_MSYS" | "$OS_WIN32")
        pwd -W
        ;;

      esac
    )
  )

  log "Generating the httpd.conf aliases needed for the application." "$INFO"

  if ! touch "$HTTP_CONF_ALIAS_FILE"; then
    log "Creation of $HTTP_CONF_ALIAS_FILE failed." "$ERROR"
  fi

  if ! echo "Alias \"$APP_DIRECTORY/fwa\" \"$REAL_PROJECT_PATH/CIDSAF/public/fwa\"" >"$HTTP_CONF_ALIAS_FILE"; then
    log "Writing to $HTTP_CONF_ALIAS_FILE failed." "$ERROR"
  fi

  if ! echo "Alias \"$APP_DIRECTORY\" \"$REAL_PROJECT_PATH/public/\"" >>"$HTTP_CONF_ALIAS_FILE"; then
    log "Writing to $HTTP_CONF_ALIAS_FILE failed." "$ERROR"
  fi

  log "Generated the httpd.conf aliases needed for the application." "$INFO"
}

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Process
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

# Announcing script start up.
log "" "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log " App Setup : $SCRIPT_VERSION_CLEAN" "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log "" "$SYSTEM"

log "Checking for established .env file." "$INFO"

if [ -f "$ENV_FILENAME" ]; then
  log "Environment file has been established. Skipping .env setup." "$INFO"
else
  log "Environment file has not been established. Would you like to set it up?" "$WARN"
  echo -e ""
  PS3="Please select: "
  select OPT in Yes No; do
    case $OPT in
    Yes)
      env_questions
      break
      ;;
    No)
      log "Skipping env generation." "$INFO"
      break
      ;;
    esac
  done
fi

log "Checking for established app sub directory file:" "$INFO"
if [ -f "$APP_SUB_DIRECTORY_FILE" ]; then
  log "App sub directory file found. Checking configuration." "$INFO"

  APP_SUB_DIRECTORY=$(cat "$APP_SUB_DIRECTORY_FILE")
  if [[ "$APP_SUB_DIRECTORY" =~ ^(/|/.*/)$ ]]; then
    log "Provided subdirectory is valid. Setting application to subdirectory: $APP_SUB_DIRECTORY" "$INFO"
  else
    log "Invalid sub directory configuration detected." "$ERROR"
    end_processing 1
  fi
else
  while :; do
    log "App sub directory file has not been established." "$INFO"
    log "NOTE:" "$INFO"
    log "The provided sub directory must start with with a forward slash." "$INFO"
    log "A ending forward slash must be included a sub directory is used." "$INFO"
    log "Examples:" "$INFO"
    log "          /" "$INFO"
    log "          /baseapp/" "$INFO"
    echo -e ""
    read -erp "Provide the sub directory of the application: " APP_SUB_DIRECTORY

    if [[ ! "$APP_SUB_DIRECTORY" =~ ^(/|/.*/)$ ]]; then
      log "Invalid sub directory entered." "$ERROR"
    else
      break
    fi
  done
fi

auto_version_question

log "" "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log " Processing setup " "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log "" "$SYSTEM"

install_submodules
process_public_htaccess
generate_httpd_conf_aliases_file

if [[ "$SET_UP_ENVIRONMENT_FILE" == 1 ]]; then
  process_env_file
fi

if [[ "$RUN_DATABASE_MIGRATIONS" == 1 ]]; then
  run_database_migrations
fi

if [[ "$INSTALL_NODE_MODULES" == 1 ]]; then
  install_node_modules
fi

if [[ "$BUILD_FRONT_END" == 1 ]]; then
  build_front_end
fi

if [[ "$ACTIVATE_GIT_HOOKS_AUTO_VERSION" == 1 ]]; then
  activate_auto_version
fi

log "Setup complete" "$INFO"
end_processing 0
