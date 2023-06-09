#!/usr/bin/env bash

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Script version
# Do not change this section. The GIT pre-commit will keep the script version up to date.
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

VUE_FRONTEND_NODE_MODULES_URI="./frontend/node_modules"
VUE_FRONTEND_URI="./frontend/"

# The version number below is automatically updated by the commit methods.
# Do not change the formatting.
SCRIPT_VERSION="
@version 0.0.0.A_068_5ab63a5_2022-04-11_13:02:42
"

# Removing white spaces.
SCRIPT_VERSION_CLEAN="${SCRIPT_VERSION//[$'\t\r\n']/}"

#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------
# Functions
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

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

# Get date in ISO format.
NOW="$(date +"%Y-%m-%d_%s")"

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
# Sets the mode of the log file to 600
function set_log_mode() {
  if [ ! -f "$LOG_FILE" ]; then
    touch "$LOG_FILE"

    # shellcheck disable=SC2181
    if [ $? -ne 0 ]; then
      email_error "Log file could not be created."
      end_processing 1
    fi
  fi

  if [ -f "$LOG_FILE" ]; then
    # Changing the mode on the file.
    chmod 600 "$LOG_FILE"
  fi
} # End set_log_mode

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
# Process
#-----------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------

# Announcing script start up.
log "" "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log "Building Vue Front End: $SCRIPT_VERSION_CLEAN" "$SYSTEM"
log "---------------------------------------------------------------------------" "$SYSTEM"
log "" "$SYSTEM"

log "Updating NPX browsers list." $INFO

(
  if ! cd "$VUE_FRONTEND_URI"; then
    log "CD failed." "$ERROR"
    end_processing 1
  fi

  if npx update-browserslist-db@latest --update-db; then
    log "Updating browser list executed successfully." "$DEBUG"
  else
    log "Updating browser list failed." "$ERROR"
    end_processing 1
  fi
)

log "Executing NPM install." $INFO
(
  if ! cd "$VUE_FRONTEND_URI"; then
    log "CD failed." "$ERROR"
    end_processing 1
  fi

  if npm install; then
    log "Node modules installed successfully." "$DEBUG"
  else
    log "Node modules installation failed." "$ERROR"
    end_processing 1
  fi
)

log "Executing NPM run build." $INFO

(
  if ! cd "$VUE_FRONTEND_URI"; then
    log "CD failed." "$ERROR"
    end_processing 1
  fi

  if npm run build; then
    log "Npm run build executed successfully." "$DEBUG"
  else
    log "Npm run build failed." "$ERROR"
    end_processing 1
  fi
)

log "Front end built Done." $INFO
end_processing 0
