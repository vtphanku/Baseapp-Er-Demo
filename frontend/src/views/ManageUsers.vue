// Provides the Manage Users Page. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25

<script>
// It needs to be clear to the end devs what packages are being used and why. Better docs needed.
import UsersService from '@/services/UsersService';
import UserGroupsService from '@/services/UserGroupsService';
import {AppState} from '@/state/AppState';
import useVuelidate from '@vuelidate/core';
import {alpha, helpers, required} from '@vuelidate/validators';
import DataTable from 'primevue/datatable';
import {FilterMatchMode} from '@primevue/core/api';
import Toast from 'primevue/toast';
import ConfirmPopup from 'primevue/confirmpopup';
import Column from 'primevue/column';
import {formatCI4Timestamps, formatNA} from '@/composables/CI4Converters';
import SALoadingOverlay from '@/components/SALoadingOverlay.vue';
import Popover from 'primevue/popover';
import Fluid from 'primevue/fluid';
import SASelect from '@/components/standard/SASelect.vue';
import SAIconField from '@/components/standard/SAIconField.vue';
import SAMessage from '@/components/standard/SAMessage.vue';
import SAButton from '@/components/standard/SAButton.vue';
import SADialog from '@/components/standard/SADialog.vue';
import SAInputText from '@/components/standard/SAInputText.vue';
import SASelectButton from '@/components/standard/SASelectButton.vue';
import {toastError, toastSuccess} from '@/composables/ToastHandlers.js';
import UserGuide from '@/components/standard/UserGuide.vue';
import {requiredWithFieldName} from '@/composables/ValidationHelpers.js';
import PageTitleManager from '@/composables/PageTitleManager.js';

/**
 * Provides the manage users view.
 */
export default {
  // Name of the component.
  name: 'ManageUsers',

  // Reference to users service.
  usersService: null,
  // Reference to user group service.
  userGroupsService: null,
  pageTitleManager: null,

  // Confirmation dialog.
  confirm: null,
  dataTablesFilters: null,

  // Registering the other components used in this component.
  components: {
    DataTable,
    Column,
    ConfirmPopup,
    Toast,
    SASelect,
    SAIconField,
    SALoadingOverlay,
    Popover,
    Fluid,
    SAButton,
    SAMessage,
    SADialog,
    SAInputText,
    SASelectButton,
    UserGuide
  },

  // Setting up data points for this component.
  data() {
    // noinspection JSUnresolvedVariable
    return {
      pageTitle: 'Manage Users',
      AppState,
      displayReEnableWarning: false,
      // Variable for holding the rows being edited.
      editingRows: [],
      // Stores the auto user management configurations.
      autoUserManagementConfigurations: {
        autoUserManagement: false,
        processNoLoginAccounts: false,
        processLastLoginAccounts: false,
        reEnabledGracePeriod: '',
        noLoginDateInterval: '',
        lastLoginDateInterval: ''
      },
      // Fetching the current user's ID from the app state.
      currentUserID: AppState.currentUser.getUserEntityProperty('id'),
      // Stores the collected form data.
      formData: {},
      // Stores the list of the users.
      users: [],
      // Stores the list of user groups.
      userGroups: [],
      // Contains any errors received from the server.
      serverErrors: {},
      labelEnabledOptions: [
        {label: 'Enabled', value: '1'},
        {label: 'Disabled', value: '0'}
      ],
      // New user object for when user creates new user.
      newUser: {
        pid: '',
        first_name: '',
        last_name: '',
        user_group_id: null,
        // Stores the reference to the user group selected in the interface.
        user_group_selected: null
      },
      // Determines if the form has been submitted.
      isSubmitted: false,
      isSubmitting: false,
      // Determines if the user has entered a PID for user creation that already exists in the users list.
      userAlreadyExists: false,
      isInvalidPid: false,
      // Determines if the loading overlay is showing.
      isLoading: false,
      // Determines if the create user dialog is showing.
      createUserDialog: false,
      // Contains the datatables filters.
      dataTablesFilters: {
        global: {value: null, matchMode: FilterMatchMode.CONTAINS}
      },
      // Determines if the datatable loader is showing.
      dataTableLoading: true,
      // Denotes the dialog breakpoints.
      dialogBreakpoints: {
        '7680px': '50vw',
        '1920px': '75vw',
        '768px': '95vw'
      },
      paginatorTemplate: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
        '768px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        '992px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
      },
      pcPaginatorOptions: {
        pcPaginator: {
          root: {
            style: 'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
          },
          firstIcon: {
            style: 'background: color: var(--vt-white); outline-color: var(--vt-white);'
          },
          lastIcon: {
            style: 'background: color: var(--vt-white); outline-color: var(--vt-white);'
          }
        },
        pageButton: {
          root: {
            style: 'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
          }
        }
      }
    };
  },

  /**
   * Set up method.
   */
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {v$: useVuelidate()};
  },

  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true
    // $lazy: true
  },

  /**
   * Created method.
   */
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    // Establishing the users service.
    this.usersService = new UsersService();
    // Establishing the user groups service.
    this.userGroupsService = new UserGroupsService();
  },

  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      newUser: {
        pid: {
          required: requiredWithFieldName('PID')
        },
        first_name: {
          required: requiredWithFieldName('First name'),
          alpha: helpers.withMessage('First name must only contain alphabetic characters.', alpha)
        },
        last_name: {
          required: requiredWithFieldName('Last name'),
          alpha: helpers.withMessage('Last name must only contain alphabetic characters.', alpha)
        },
        user_group_selected: {required}
      }
    };
  },

  // Methods available in this component.
  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastSuccess,
    /**
     * Toggles the auto disable info popover.
     * @param event The event.
     */
    autoDisableInfoToggle(event) {
      this.$refs.disabled_account_info.toggle(event);
    },

    /**
     * Fetches the auto user management configurations from the server.
     * @returns {Promise<void>}
     */
    async readAutoUserManagementConfigurations() {
      // Processing the request to create a new user.
      this.usersService
        .readAutoUserManagementConfigs()
        .then((response) => {
          this.autoUserManagementConfigurations = response.data;
        })
        .catch((error) => {
          this.toastError(error);
        });
    },

    /**
     * Handles the event to enable or disable a user account.
     * @param event The event.
     * @param userData The user data.
     */
    enableDisableUser(event, userData) {
      let id = userData.id,
        previousState = userData.enabled,
        updatedBy = userData.updated_by,
        state = event.value;

      // There is nothing to do if the previous state is the same as the user selected state.
      if (previousState === state) return;
      if (state && updatedBy === 'auto_disable') {
        this.displayReEnableWarning = true;
      }

      let payload = {
        id: id,
        enabled: state
      };

      this.dataTableLoading = true;

      // Processing the request to create a new user.
      this.usersService
        .update(id, payload)
        .then((response) => {
          let updatedUser = response.data;

          // Removing the current user from the list of users.
          this.users = this.users.filter((user) => {
            // noinspection JSUnresolvedVariable
            return user.id !== updatedUser.id;
          });

          // Adding the update user record back into the users array.
          this.users.push(updatedUser);

          // Showing the toaster message.
          this.toastSuccess('The user has been updated.');
        })
        .catch((error) => {
          this.toastError(error);
        })
        .finally(() => {
          // Hiding the loading overlay.
          this.dataTableLoading = false;
        });
    },

    /**
     * Handles the updating of a user event.
     * @param event The event.
     */
    async onRowEditSave(event) {
      // Checking to see if the provided PID does not match another user's ID in case they edited the PID.
      const matches = this.users.filter((user) => {
        return user.pid === event.newData.pid;
      });

      // if the length of matches is greater than 1, then the PID is not unique.
      if (matches.length > 1) {
        this.toastSuccess('The PID is already in use by another user.');
        this.isInvalidPid = true;
        return;
      }

      // Building the payload object.
      let payload = {
        first_name: event.newData.first_name,
        last_name: event.newData.last_name,
        pid: event.newData.pid,
        user_group_id: event.newData.user_group_id
      };

      // Activating the loading overlay.
      this.isLoading = true;

      // Processing the request to create a new user.
      this.usersService
        .update(event.data.id, payload)
        .then((response) => {
          let updatedUser = response.data;

          // Removing the current user from the list of users.
          this.users = this.users.filter((user) => {
            // noinspection JSUnresolvedVariable
            return user.id !== updatedUser.id;
          });

          // Adding the update user record back into the users array.
          this.users.push(updatedUser);

          // Showing the toaster message.
          this.toastSuccess('The user has been updated.');
        })
        .catch((error) => {
          // Displaying the errors to the user via toaster.
          for (const property in error.error.response.data.messages) {
            // The server should only respond with an error message on the PID if the PID is invalid.
            if (property === 'pid') {
              // Activating the error message on the field.
              this.isInvalidPid = true;
            }

            this.toastError(error);
          }
        })
        .finally(() => {
          // Hiding the loading overlay.
          this.isLoading = false;
        });
    },

    /**
     * Resets the custom PID validations.
     */
    resetCustomValidations() {
      // Resetting the custom error messages.
      this.isInvalidPid = false;
      this.userAlreadyExists = false;
    },

    /**
     * Returns true if, and only if, the specified PID is not already present in the users list.
     * @param pid The PID.
     * @returns {boolean} True if the specified PID is not in the users list.
     */
    isUniquePid(pid) {
      if (!pid || pid === '') return true;
      return !this.users.some((user) => {
        return user.pid === pid;
      });
    },

    /**
     * Handles displaying the create user dialog.
     */
    showNewUserDialog() {
      // Resetting the new user object to prevent data leak.
      this.newUser = {};
      // Setting the isSubmitted flag to false.
      this.isSubmitted = false;
      this.isSubmitting = false;
      // Showing the create user dialog.
      this.createUserDialog = true;
    },

    /**
     * Defines the behavior for when a user submits a create new user event.
     */
    async createNewUser() {
      // Flipping flag to indicate the user has attempted to submit the new user form.
      this.isSubmitted = true;
      this.isSubmitting = true;
      // Telling the Vuelidate that the form is now dirty.
      this.v$.$touch();

      // Requesting for Vuelidate to validate the form.
      const isValid = await this.v$.$validate();

      // Is the data in the form invalid?
      if (!isValid) {
        this.isSubmitting = false;
        // The data in the form is not valid.
        // Returning as there is nothing to do.
        return;
      }

      // Checking to see if the provided PID is unique.
      if (!this.isUniquePid(this.newUser.pid)) {
        this.userAlreadyExists = true;
        this.isSubmitting = false;
        return;
      }

      // Displaying the loading overlay.
      // This prevents the user from submitting the form more than once.
      this.isLoading = true;

      // Pulling the ID number out of the object from the dropdown data.
      this.newUser.user_group_id = this.newUser.user_group_selected.id;

      // Processing the request to create a new user.
      this.usersService
        .create(this.newUser)
        .then((response) => {
          // Hiding the create user dialog.
          this.createUserDialog = false;
          this.users.push(response.data);
          this.toastSuccess('The user has been created.');
        })
        .catch((error) => {
          // Displaying the errors to the user via toaster.
          for (const property in error.error.response.data.messages) {
            // The server should only respond with an error message on the PID if the PID is invalid.
            if (property === 'pid') {
              // Activating the error message on the field.
              this.isInvalidPid = true;
            }

            this.toastError(error);

            // Re-enabling the form buttons.
            this.isSubmitting = false;
          }
        })
        .finally(() => {
          // Hiding the loading overlay.
          this.isLoading = false;
        });
    },

    /**
     * Handles hiding the create user dialog.
     */
    hideNewUserDialog() {
      // Hiding the create user dialog.
      this.createUserDialog = false;
    },
    /**
     * Handles the user delete event.
     * @param event The event.
     */
    async userDeleteConfirm(event) {
      // Setting a temporary constant to reference the user ID upon confirmation.
      const id = event.currentTarget.getAttribute('data-id');
      this.$confirm.require({
        target: event.currentTarget,
        message: 'Are you sure you want to delete this user?',
        icon: 'pi pi-exclamation-triangle',
        accept: () => {
          // Displaying the loading overlay.
          // This prevents the user from submitting the form more than once.
          this.isLoading = true;

          // Executing the delete request to the server.
          this.usersService
            .delete(id)
            .then(() => {
              // The server responded with a successful response.
              // Filtering out the recently deleted user to update the user interface.
              this.users = this.users.filter((user) => {
                return user.id !== id;
              });

              // Displaying toaster message.
              this.toastSuccess('The user has been deleted.');
            })
            .catch((error) => {
              // Displaying the errors to the user via toaster.
              this.toastError(error);
            })
            .finally(() => {
              // Disabling the loading overlay.
              this.isLoading = false;
            });
        }
      });
    },

    /**
     * Returns the name of the user group for the specified ID.
     * @param userGroupId
     */
    getUserGroupName(userGroupId) {
      // Ensuring the data is present before attempting to array filter.
      if (this.userGroups.length === 0) {
        return '';
      }
      return this.userGroups.filter((userGroup) => {
        return userGroup.id === userGroupId;
      })[0]['name'];
    },

    /**
     * Returns the CI4 provided timestamp as a human-readable timestamp.
     * @param timestamp The timestamp.
     * @returns {string} The human-readable timestamp.
     */
    formatTimeStamp(timestamp) {
      return formatCI4Timestamps(timestamp);
    },

    /**
     * Returns the property if not null and not empty or 'N/A'.
     * @param property The property.
     * @returns {string} The human-readable property.
     */
    formatProperty(property) {
      return formatNA(property);
    }
  },

  /**
   * Code placed in this method will be automatically executed upon the component being mounted in the DOM.
   */
  async mounted() {
    // Checking to see if the user has the permission to view this route.
    if (!AppState.currentUser.hasPermission('admin.users.manage')) {
      // noinspection JSUnresolvedReference
      await this.$router.push('/');
      return;
    }

    Promise.all([
      this.readAutoUserManagementConfigurations(),
      // Fetching the current users for the data table.
      this.usersService.readUsers().then((response) => {
        this.users = response.data;
      }),
      this.userGroupsService.readUserGroups().then((response) => (this.userGroups = response.data))
    ]).then(() => {
      // Disabling the datatables loading spinner.
      this.dataTableLoading = false;
      this.isLoading = false;
    });
  },
  /* Computed */
  computed: {
    /**
     * Returns the user guide title for the Manage Users page.
     * @returns {string} The user guide title.
     */
    userGuideTitle() {
      return `<i class="pi pi-info-circle mr-2"></i>View the <em style="font-weight: bold">Manage Users</em> page user guide.`;
    },
    /**
     * Returns the user guide content for the Manage Users page.
     * @returns {string} The user guide message.
     */
    userGuideContent() {
      return `
          <div style="margin-top: 0.8em;">
            <p class="mb-3">This page allows you to manage users who may access the application. You can create, edit, enable/disable, and delete user accounts as needed.</p>
            <p style="margin-bottom: 1em;">
              <strong>How to use this page:</strong>
            </p>
            <ul style="margin-left: 1.5rem; list-style-type: disc;">
            	<li style="margin-bottom: 0.5em;margin-left: 1em;">
                <strong>Creating a New User:</strong> Click the "New User" button to open the create user dialog. Fill in the required fields (PID, First Name, Last Name, User Group) and click "Create User" to add the new user.
              </li>
              <li style="margin-bottom: 0.5em;margin-left: 1em;">
                <strong>Editing a User:</strong> Click the pencil icon next to a user to enable edit mode. Modify the desired fields and click the checkmark icon to save changes or the "X" icon to cancel.
              </li>
              <li style="margin-bottom: 0.5em;margin-left: 1em;">
                <strong>Enabling/Disabling a User:</strong> Use the toggle button in the "Enabled" column to enable or disable a user account. The user of a disabled account will not be able to login to the application.
              </li>
              <li style="margin-bottom: 0.5em;margin-left: 1em;">
                <strong>Deleting a User:</strong> Click the trash can icon next to a user to delete their account. You will be prompted to confirm this action.
              </li>
              <li style="margin-bottom: 0.5em;margin-left: 1em;">
                <strong>Searching and Filtering:</strong> Use the search bar at the top of the table to filter users by keyword. You can also sort columns by clicking on the column headers.
              </li>
            </ul>
          </div>
      `;
    },
    /**
     * Returns the error message for the PID field in the create user dialog.
     * @returns {*|string}
     */
    pidErrorMessage() {
      if (this.v$.newUser.pid.$errors.length > 0) {
        return this.v$.newUser.pid.$errors[0].$message;
      } else if (this.isInvalidPid) {
        return 'The PID is invalid.';
      } else if (this.userAlreadyExists) {
        return 'The user already exists.';
      }
      return '';
    }
  }
};
</script>

<template>
  <SALoadingOverlay v-show="isLoading" />
  <Fluid>
    <div class="row">
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <SAMessage
          v-if="displayReEnableWarning"
          fieldID="re_enable_warning"
          ref="re_enable_warning"
          :life="5000"
          :sticky="false"
          class="message_black_border"
          severity="success"
          :message="`A user account will be automatically disabled if the user does not login within ${autoUserManagementConfigurations.reEnabledGracePeriod} after the account being re-enabled after being automatically disabled.`" />
      </div>
    </div>
    <UserGuide
      fieldID="manage_users_page_user_guide"
      :display="userGuideTitle"
      :content="userGuideContent" />
    <div class="row mt-4">
      <div class="col-12">
        <DataTable
          ref="dt"
          :value="users"
          v-model:editingRows="editingRows"
          v-model:filters="dataTablesFilters"
          :loading="dataTableLoading"
          responsiveLayout="scroll"
          dataKey="id"
          :paginator="true"
          :rows="25"
          editMode="row"
          class="editable-cells-table"
          showGridlines
          @row-edit-save="onRowEditSave"
          stripedRows
          sortField="id"
          :sortOrder="1"
          :paginatorTemplate="{...paginatorTemplate}"
          :rowsPerPageOptions="[25, 50, 100]"
          :rowHover="false"
          :pt="pcPaginatorOptions">
          <template #empty> No users found. </template>
          <template #header>
            <div
              class="row d-flex align-items-center justify-content-between mt-4 mt-sm-0"
              style="gap: 1rem; padding-left: 1rem; padding-right: 1rem">
              <div v-if="AppState.currentUser.hasPermissions(['admin.users.manage', 'admin.user.create'])">
                <SAButton
                  label="New user"
                  fieldID="new_user"
                  buttonType="button"
                  severity="primary"
                  :fullWidth="false"
                  :hasWhiteBackground="false"
                  @click="showNewUserDialog"
                  icon="pi pi-plus"
                  iconPos="left"
                  customStyle="width: 200px;" />
              </div>
              <div>
                <SAIconField
                  :modelValue="dataTablesFilters['global'].value"
                  fieldID="search_field"
                  label="Keyword Search"
                  inputType="text"
                  :hasWhiteBackground="false"
                  :hasError="false"
                  icon="pi pi-search"
                  :showLabel="false"
                  placeholder="Keyword Search"
                  @update:modelValue="dataTablesFilters['global'].value = $event" />
              </div>
            </div>
          </template>
          <Column
            :rowEditor="true"
            style="text-align: center"
            bodyStyle="text-align:center"
            v-if="AppState.currentUser.hasPermission('admin.user.update')"
            class="p-row-editor-init"></Column>
          <Column
            field="last_name"
            header="Last Name"
            :sortable="true">
            <template #editor="{data, field}">
              <SAInputText
                :modelValue="data[field]"
                @update:modelValue="data[field] = $event" />
            </template>
          </Column>
          <Column
            field="first_name"
            header="First Name"
            :sortable="true">
            <template #editor="{data, field}">
              <SAInputText
                :modelValue="data[field]"
                @update:modelValue="data[field] = $event" />
            </template>
          </Column>
          <Column
            field="pid"
            header="PID"
            :sortable="true">
            <template #editor="{data, field}">
              <SAInputText
                :modelValue="data[field]"
                @update:modelValue="data[field] = $event" />
            </template>
          </Column>
          <Column
            field="user_group_id"
            header="User Group"
            :sortable="true">
            <template #body="slotProps">
              {{ getUserGroupName(slotProps.data.user_group_id) }}
            </template>
            <template #editor="{data, field}">
              <SASelect
                :modelValue="data[field]"
                :options="userGroups"
                optionLabel="name"
                optionValue="id"
                label=""
                :hasWhiteBackground="false"
                :hasError="false"
                @update:modelValue="data[field] = $event" />
            </template>
          </Column>
          <Column
            field="enabled"
            header="Enabled"
            :sortable="true">
            <template #body="slotProps">
              <SASelectButton
                :modelValue="slotProps.data.enabled"
                :data-id="slotProps.data.id"
                :data-previous-state="slotProps.data.enabled"
                @change="(e) => enableDisableUser(e, slotProps.data)"
                :options="labelEnabledOptions"
                optionLabel="label"
                class="enableDisableButton"
                optionValue="value"
                :showLabel="false"
                v-if="AppState.currentUser.hasPermission('admin.user.update')" />
              <div v-else>
                {{ parseInt(slotProps.data.enabled) ? 'Enabled' : 'Disabled' }}
              </div>
            </template>
          </Column>
          <Column
            field="last_login"
            header="Last Login"
            :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{ formatProperty(slotProps.data.last_login) }}
            </template>
          </Column>
          <Column
            field="created_at"
            header="Created"
            :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{ formatTimeStamp(slotProps.data.created_at) }} ({{ slotProps.data.created_by }})
            </template>
          </Column>
          <Column
            field="updated_at"
            header="Updated"
            :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{ formatTimeStamp(slotProps.data.updated_at) }} ({{ formatProperty(slotProps.data.updated_by) }})
            </template>
          </Column>
          <Column
            header=""
            :sortable="false"
            class="user_delete_container"
            v-if="AppState.currentUser.hasPermissions(['admin.users.manage', 'admin.user.delete'])">
            <template #body="slotProps">
              <SAButton
                buttonType="button"
                severity="secondary"
                :fullWidth="false"
                :hasWhiteBackground="false"
                @click="userDeleteConfirm($event)"
                icon="pi pi-trash"
                iconPos="left"
                customStyle="background-color: transparent; color: white;"
                customClass="p-row-editor-init"
                :data-id="slotProps.data.id"
                v-if="currentUserID !== slotProps.data.id"
                variant="outlined" />
            </template>
          </Column>
        </DataTable>
      </div>
    </div>
  </Fluid>

  <SADialog
    :visible="createUserDialog"
    :breakpoints="dialogBreakpoints"
    :modal="true"
    header="New User"
    @update:visible="createUserDialog = $event">
    <Fluid>
      <div
        class="row d-flex"
        style="gap: 1rem">
        <div class="col-12 col-md-6 field mt-4">
          <SAInputText
            :model-value="newUser.pid"
            label="PID"
            fieldID="newUserPid"
            type="text"
            :hasError="isSubmitted && (v$.newUser.pid.$error || userAlreadyExists)"
            :errorMessage="pidErrorMessage"
            :hasWhiteBackground="false"
            :disabled="this.isLoading"
            @update:modelValue="newUser.pid = $event"
            @update:isError="this.v$.newUser.pid.$reset() && this.resetCustomValidations"
            @update:validate="this.v$.newUser.pid.$touch()" />
        </div>
        <div class="col-12 col-md-6 field mt-4">
          <SAInputText
            :model-value="newUser.first_name"
            label="First name"
            fieldID="newUserFirstName"
            type="text"
            :hasError="isSubmitted && v$.newUser.first_name.$error"
            :errorMessage="
              v$.newUser.first_name.$errors.length > 0
                ? v$.newUser.first_name.$errors[0].$message
                : 'First name is required and must only contain alphabetic characters.'
            "
            :hasWhiteBackground="false"
            :disabled="this.isLoading"
            @update:modelValue="newUser.first_name = $event"
            @update:isError="this.v$.newUser.first_name.$reset()"
            @update:validate="this.v$.newUser.first_name.$touch()" />
        </div>
        <div class="col-12 col-md-6 field mt-4">
          <SAInputText
            :model-value="newUser.last_name"
            label="Last name"
            fieldID="newUserLastName"
            type="text"
            :hasError="isSubmitted && v$.newUser.last_name.$error"
            :errorMessage="
              v$.newUser.last_name.$errors.length > 0
                ? v$.newUser.last_name.$errors[0].$message
                : 'Last name is required and must only contain alphabetic characters.'
            "
            :hasWhiteBackground="false"
            :disabled="this.isLoading"
            @update:modelValue="newUser.last_name = $event"
            @update:isError="this.v$.newUser.last_name.$reset()"
            @update:validate="this.v$.newUser.last_name.$touch()" />
        </div>
        <div class="col-12 col-md-6 field mt-4">
          <SASelect
            fieldID="newUserUserGroup"
            :model-value="newUser.user_group_selected"
            :options="userGroups"
            optionLabel="name"
            optionValue="id"
            label="User Group"
            :hasWhiteBackground="false"
            :hasError="isSubmitted && v$.newUser.user_group_selected.$error"
            errorMessage="Please select a user group."
            @update:modelValue="newUser.user_group_selected = $event"
            @update:isError="this.v$.newUser.user_group_selected.$reset()"
            @update:validate="this.v$.newUser.user_group_selected.$touch()" />
        </div>
      </div>
    </Fluid>
    <template #footer>
      <SAButton
        label="Cancel"
        fieldID="cancel_new_user_btn"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        :disabled="isSubmitting"
        @click="hideNewUserDialog"
        icon="pi pi-times"
        iconPos="left"
        customStyle="width: 150px;" />
      <SAButton
        label="Save"
        fieldID="save_new_user_btn"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        :disabled="isSubmitting"
        @click="createNewUser"
        icon="pi pi-check"
        iconPos="left"
        customStyle="width: 150px;" />
    </template>
  </SADialog>

  <ConfirmPopup></ConfirmPopup>
  <Popover ref="disabled_account_info">
    <SAMessage
      severity="info"
      :closable="false"
      :hasHTML="true">
      <ul id="auto_user_management_rules">
        <li v-if="this.autoUserManagementConfigurations.processNoLoginAccounts">
          A user account will be automatically disabled if created and the user does not login within
          {{ this.autoUserManagementConfigurations.noLoginDateInterval }}.
        </li>
        <li v-if="this.autoUserManagementConfigurations.processLastLoginAccounts">
          A user account will be automatically disabled if the user does not login within
          {{ this.autoUserManagementConfigurations.lastLoginDateInterval }}.
        </li>
      </ul>
    </SAMessage>
  </Popover>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
#auto_user_management_rules {
  list-style: disc;
  padding: 0 0 1rem 2rem;
}

.message_black_border {
  border: 1px solid #000;
  color: #000;
}
</style>
