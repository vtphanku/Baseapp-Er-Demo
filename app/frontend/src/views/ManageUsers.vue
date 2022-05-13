/**
* Provides an example of how to handle forms within Vue.
* @author Joseph Pahl - phanku@vt.edu
* @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
*/

<template>
  <SALoadingOverlay v-show="isLoading"></SALoadingOverlay>

  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h1>Manage Users</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-12">

        <DataTable ref="dt" :value="users" responsiveLayout="scroll" dataKey="id" :paginator="true"
                   :rows="50" editMode="row" class="editable-cells-table" showGridlines
                   v-model:editingRows="editingRows" @row-edit-save="onRowEditSave"
                   v-model:filters="dataTablesFilters" :loading="dataTableLoading" stripedRows
                   paginatorTemplate="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink">
          <template #empty>
            No users found.
          </template>
          <template #loading>
            Loading users. Please wait.
          </template>
          <template #header>
            <div class="table-header flex flex-column md:flex-row justify-content-between flex">
              <div class="mb-2 md:m-0 p-as-md-center flex justify-content-start">
                <button id="new_user" class="btn btn-primary" @click="showNewUserDialog">New User</button>
              </div>
              <!-- nice concept here.. have error messages be handled easily. -->
              <span class="p-input-icon-left flex justify-content-end">
               <span class="p-input-icon-left">
                   <i class="pi pi-search"/>
                   <InputText v-model="dataTablesFilters['global'].value" placeholder="Keyword Search"/>
               </span>
              </span>
            </div>
          </template>

          <column header="" :sortable="false" class="user_delete_container">
            <template #body="slotProps">
              <button label="Delete" class="p-row-editor-init p-link" type="button" @click="userDeleteConfirm($event)"
                      :data-id="slotProps.data.id"
                      v-if="currentUserID !== slotProps.data.id">
                <i class="pi pi-trash"></i>
              </button>
            </template>
          </column>
          <!-- I still question if there is an easier way to leverage vue on this front other than handling column defs. -->
          <Column field="id" header="ID" :sortable="true"></Column>
          <Column field="pid" header="PID" :sortable="true">
            <template #editor="{ data, field }">
              <InputText v-model="data[field]" autofocus/>
            </template>
          </Column>
          <Column field="first_name" header="First Name" :sortable="true">
            <template #editor="{ data, field }">
              <InputText v-model="data[field]" autofocus/>
            </template>
          </Column>
          <Column field="last_name" header="Last Name" :sortable="true">
            <template #editor="{ data, field }">
              <InputText v-model="data[field]" autofocus/>
            </template>
          </Column>
          <Column field="user_group_id" header="User Group" :sortable="true">
            <template #body="slotProps">
              {{ getUserGroupName(slotProps.data.user_group_id) }}
            </template>
            <template #editor="{ data, field }">
              <Dropdown v-model="data[field]" :options="userGroups" optionLabel="name" optionValue="id"></Dropdown>
            </template>
          </Column>
          <Column field="last_login" header="Last Login" :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{formatProperty(slotProps.data.last_login)}}
            </template>
          </Column>
          <Column field="created_at" header="Created" :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{formatTimeStamp(slotProps.data.created_at)}}
            </template>
          </Column>
          <Column field="created_by" header="Created By" :sortable="true"></Column>
          <Column field="updated_at" header="Updated" :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{formatTimeStamp(slotProps.data.updated_at)}}
            </template>
          </Column>
          <Column field="updated_by" header="Updated By" :sortable="true">
            <!--suppress JSUnresolvedVariable -->
            <template #body="slotProps">
              {{formatProperty(slotProps.data.updated_by)}}
            </template>
          </Column>
          <Column :rowEditor="true" style="width:10%; min-width:8rem" bodyStyle="text-align:center"></Column>
        </DataTable>
      </div>
    </div>
  </section>

  <!-- Sadly I am a fan of the dirty state.  -->
  <Dialog v-model:visible="createUserDialog" :style="{width: '450px'}" header="New User" :modal="true" class="p-fluid"
          @closed="v$.$reset()">
    <div class="p-fluid grid p-3">
      <div class="field col-12">
          <span class="p-float-label">
              <InputText id="newUserPid" type="text" v-model.trim="newUser.pid" autofocus
                         :class="{'p-invalid': isSubmitted && (v$.newUser.pid.$error || userAlreadyExists)}"
                         @blur="resetCustomValidations"/>
              <label for="newUserPid">PID</label>
          </span>
        <div v-if="userAlreadyExists" class="p-error">The user already exists.</div>
        <div v-if="isInvalidPid" class="p-error">The PID is invalid.</div>
        <div v-if="isSubmitted && v$.newUser.pid.$error">
          <div v-for="error in v$.newUser.pid.$errors" :key="error">
            <small class="p-error">{{ error.$message }}</small>
          </div>
        </div>
      </div>
      <div class="field col-12">
          <span class="p-float-label">
              <InputText id="newUserFirstName" type="text" v-model.trim="newUser.first_name"
                         :class="{'p-invalid': isSubmitted && v$.newUser.first_name.$error}"/>
              <label for="newUserFirstName">First name</label>
          </span>
        <small class="p-error" v-if="isSubmitted && v$.newUser.first_name.$error">First name is required.</small>
      </div>
      <div class="field col-12">
          <span class="p-float-label">
              <InputText id="newUserLastName" type="text" v-model.trim="newUser.last_name"
                         :class="{'p-invalid': isSubmitted && v$.newUser.last_name.$error}"/>
              <label for="newUserLastName">Last name</label>
          </span>
        <small class="p-error" v-if="isSubmitted && v$.newUser.last_name.$error">Last name is required.</small>
      </div>
      <div class="field col-12">
          <span class="p-float-label">
              <Dropdown id="newUserUserGroup" v-model="newUser.user_group_selected" :options="userGroups"
                        optionLabel="name"
                        :class="{'p-invalid': isSubmitted && v$.newUser.user_group_selected.$error}">
              </Dropdown>
              <label for="newUserUserGroup" class="mb-3">User Group</label>
          </span>
        <small class="p-error" v-if="isSubmitted && v$.newUser.user_group_selected.$error">Please select a user
          group.</small>
      </div>
    </div>
    <template #footer>
      <button class="pi pi-times btn btn-primary" @click="hideNewUserDialog" :disabled="isSubmitting"> Cancel</button>
      <button class="pi pi-check btn btn-primary" @click="createNewUser" :disabled="isSubmitting"> Save</button>
    </template>
  </Dialog>

  <ConfirmPopup></ConfirmPopup>
  <Toast/>
</template>

<script>

// It needs to be clear to the end devs what packages are being used and why. Better docs needed.
import UsersService from "@/services/UsersService";
import UserGroupsService from "@/services/UserGroupsService";
import {AppState} from "@/state/AppState";

// @see https://vuelidate-next.netlify.app/
import useVuelidate from '@vuelidate/core';
import {required, helpers} from '@vuelidate/validators';

// @see https://www.primefaces.org/primevue/#/datatable
// @see https://www.primefaces.org/primevue/#/datatable/dynamiccolumns
import DataTable from 'primevue/datatable';
import {FilterMatchMode} from 'primevue/api';

import Toast from 'primevue/toast';
import ConfirmPopup from 'primevue/confirmpopup';
import Column from 'primevue/column';
import Dropdown from 'primevue/dropdown';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import {formatCI4Timestamps, formatNA} from "@/composables/CI4Converters";

// Importing the SALoadingOverlay component.
import SALoadingOverlay from "@/components/SALoadingOverlay";
import PageTitleManager from "@/composables/PageTitleManager";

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
    Dialog,
    Dropdown,
    InputText,
    SALoadingOverlay
  },
  // Setting up data points for this component.
  data() {
    // noinspection JSUnresolvedVariable
    return {
      pageTitle: "Manage Users",
      // Variable for holding the rows being edited.
      editingRows: [],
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
      // New user object for when user creates new user.
      newUser: {
        pid: '',
        first_name: '',
        last_name: '',
        user_group_id: null,
        // Stores the reference to the user group selected in the interface.
        user_group_selected: null,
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
        'global': {value: null, matchMode: FilterMatchMode.CONTAINS},
      },
      // Determines if the datatable loader is showing.
      dataTableLoading: true,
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
    $autoDirty: true,
    // $lazy: true
  },

  /**
   * Created method.
   */
  created() {
    // Establishing the users service.
    this.usersService = new UsersService();
    // Establishing the user groups service.
    this.userGroupsService = new UserGroupsService();
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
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
          required: helpers.withMessage('PID is required.', required),
        },
        first_name: {required},
        last_name: {required},
        user_group_selected: {required}
      },
    };
  },
  // Methods available in this component.
  methods: {


    /**
     * Handles the updating of a user event.
     * @param event The event.
     */
    async onRowEditSave(event) {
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
      this.usersService.update(event.data.id, payload).then((response) => {
        let updatedUser = response.data;

        // Removing the current user from the list of users.
        this.users = this.users.filter((user) => {
          // noinspection JSUnresolvedVariable
          return user.id !== updatedUser.id;
        });

        // Adding the update user record back into the users array.
        this.users.push(updatedUser);

        // Showing the toaster message.
        this.$toast.add({
          severity: 'success', summary: 'Success', detail: 'The user has been updated.', life: 3000
        });
      }).catch((error) => {
        // Displaying the errors to the user via toaster.
        for (const property in error.error.response.data.messages) {
          // The server should only respond with an error message on the PID if the PID is invalid.
          if (property === 'pid') {
            // Activating the error message on the field.
            this.isInvalidPid = true;
          }

          this.$toast.add({
            severity: 'error', summary: 'Error!', detail:
                error.error.response.data.messages[property],
            life: 3000
          });
        }
      }).finally(() => {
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
        return user.pid === pid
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
      this.usersService.create(this.newUser).then((response) => {
        // Hiding the create user dialog.
        this.createUserDialog = false;
        this.users.push(response.data);
        this.$toast.add({
          severity: 'success', summary: 'Success', detail: 'The user has been created.', life: 3000
        });
      }).catch((error) => {

        // Displaying the errors to the user via toaster.
        for (const property in error.error.response.data.messages) {
          // The server should only respond with an error message on the PID if the PID is invalid.
          if (property === 'pid') {
            // Activating the error message on the field.
            this.isInvalidPid = true;
          }

          this.$toast.add({
            severity: 'error', summary: 'Error!', detail:
                error.error.response.data.messages[property],
            life: 3000
          });

          // Re-enabling the form buttons.
          this.isSubmitting = false;
        }
      }).finally(() => {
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
      // Setting the is submitted flag to false.
      this.isSubmitted = false;
      this.isSubmitting = false;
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
          this.usersService.delete(id).then(() => {

            // The server responded with a successful response.
            // Filtering out the recently deleted user to update the user interface.
            this.users = this.users.filter(user => {
              return user.id !== id
            });

            // Displaying toaster message.
            this.$toast.add({
              severity: 'success', summary: 'Success', detail: 'The user has been deleted.', life: 3000
            });
          }).catch((error) => {

            // Displaying the errors to the user via toaster.
            for (const property in error.error.response.data.messages) {
              this.$toast.add({
                severity: 'error', summary: 'Error!', detail:
                    error.error.response.data.messages[property],
                life: 3000
              });
            }

          }).finally(() => {
            // Disabling the loading overlay.
            this.isLoading = false;
          });
        }
      })
    },
    /**
     * Returns the name of the user group for the specified ID.
     * @param userGroupId
     */
    getUserGroupName(userGroupId) {
      // Ensuring the data is present before attempting to array filter.
      if (this.userGroups.length === 0) {
        return ''
      }
      return this.userGroups.filter((userGroup) => {
        return userGroup.id === userGroupId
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
    },
  },
  /**
   * Code placed in this method will be automatically executed upon the component being mounted in the DOM.
   */
  async mounted() {

    Promise.all([
      // Fetching the current users for the data table.
      this.usersService.readUsers().then((response) => {
        this.users = response.data}),
      this.userGroupsService.readUserGroups().then((response) => this.userGroups = response.data)
    ]).then(()=>{
        // Disabling the datatables loading spinner.
        this.dataTableLoading = false;
    })
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>
@import 'primeicons/primeicons.css';
@import 'primeflex/primeflex.min.css';
@import "../assets/scss/hr";

h1, h2 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}

.p-datatable .p-sortable-column:not(.p-highlight):hover {
  background: #861f41;
  color: rgba(255, 255, 255, 0.87);
}

::v-deep(.editable-cells-table td.p-cell-editing) {
  padding-top: 0;
  padding-bottom: 0;
}


</style>