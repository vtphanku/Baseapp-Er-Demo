// Interface for managing user group permissions. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25

<script>
import {AppState} from '@/state/AppState';
import useVuelidate from '@vuelidate/core';
import Toast from 'primevue/toast';
import SALoadingOverlay from '@/components/SALoadingOverlay.vue';
import UserGroupsService from '@/services/UserGroupsService';
import UserGroupPermissionsService from '@/services/UserGroupPermissionsService';
import PermissionsService from '@/services/PermissionsService';
import Card from 'primevue/card';
import SAListbox from '@/components/standard/SAListbox.vue';
import SADialog from '@/components/standard/SADialog.vue';
import SAInputText from '@/components/standard/SAInputText.vue';
import SAPickList from '@/components/standard/SAPickList.vue';
import SAButton from '@/components/standard/SAButton.vue';
import ConfirmPopup from 'primevue/confirmpopup';
import {required} from '@vuelidate/validators';
import Fluid from 'primevue/fluid';
import PageTitle from '@/components/PageTitle.vue';
import UserGuide from '@/components/standard/UserGuide.vue';
import PageTitleManager from '@/composables/PageTitleManager.js';

/**
 * Provides the manage user groups view.
 */
export default {
  // Name of the component.
  name: 'ManageUserGroups',
  // Reference to user group service.
  userGroupsService: null,
  // Reference to user group permissions service.
  UserGroupPermissionsService: null,
  // Reference to permissions service.
  PermissionsService: null,

  // Registering the other components used in this component.
  components: {
    UserGuide,
    PageTitle,
    SAPickList,
    Toast,
    SALoadingOverlay,
    ConfirmPopup,
    Card,
    SAListbox,
    SADialog,
    SAInputText,
    SAButton,
    Fluid
  },
  // Setting up data points for this component.
  data() {
    // noinspection JSUnresolvedVariable
    return {
      pageTitle: 'Manage User Groups',
      AppState,
      // Fetching the current user's ID from the app state.
      currentUserID: AppState.currentUser.getUserEntityProperty('id'),

      createUserGroupDialog: false,
      userGroupAlreadyExists: false,

      isSubmitted: false,
      isSubmitting: false,
      newUserGroup: {},

      permissions: [],
      userGroupPermissions: [],
      userGroups: [],

      deleteDisabled: true,
      // Key to force component re-rendering
      isLoading: false,
      // Stores the list of user groups.
      componentKey: 0,

      listUpdated: false,
      selectedUserGroup: null,
      selectedUserGroupPermissions: [
        // Available
        [],
        // Assigned
        []
      ],
      selectedUserGroupAssignedCount: 0,

      // Contains any errors received from the server.
      serverErrors: {},
      pickListPT: {
        sourceControls: {
          class: 'd-none'
        },
        targetControls: {
          class: 'd-none'
        }
      },
      // Denotes the dialog breakpoints.
      dialogBreakpoints: {
        '7680px': '50vw',
        '1920px': '50vw',
        '768px': '95vw'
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
  },

  /**
   * Created method.
   */
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    // Establishing the user groups service.
    this.userGroupsService = new UserGroupsService();
    // Establishing the user group permissions service.
    this.userGroupPermissionsService = new UserGroupPermissionsService();
    // Establishing the user group permissions service.
    this.PermissionsService = new PermissionsService();
  },
  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      newUserGroup: {
        name: {required}
      }
    };
  },
  // Methods available in this component.
  methods: {
    /**
     * Create a new User Group with the given name and refresh the picklists.
     * @param name
     */
    createUserGroup(name) {
      let newName = document.getElementById(name).value;
      this.userGroupsService
        .createUserGroup({name: newName})
        .then((response) => {
          this.$toast.add({
            severity: 'success',
            summary: 'Successfully Created User Group.',
            detail: response.statusText,
            life: 10000
          });
          this.refreshUserGroups();
          //Clear the input field
          document.getElementById('newUserGroup').value = '';
        })
        .catch((error) => {
          this.throwError(error, 'User Group name already exists.');
        });
    },

    /**
     * Delete a User Group with the given pickListGroup ID and refresh the picklists.
     */
    async deleteUserGroup() {
      if (!this.selectedUserGroup) {
        this.$toast.add({
          severity: 'warn',
          summary: 'Please select a user group to delete.',
          life: 3000
        });
        return;
      }

      // noinspection JSUnresolvedVariable
      if (this.selectedUserGroup.deletable === 1 && this.selectedUserGroup.user_count > 0) {
        this.$toast.add({
          severity: 'error',
          summary: 'The user group cannot be deleted because there are users in the group.',
          life: 3000
        });
        return;
      }

      // noinspection JSDeprecatedSymbols
      this.$confirm.require({
        target: event.currentTarget,
        message: 'Are you sure you want to delete this userGroup?',
        icon: 'pi pi-exclamation-triangle',
        accept: () => {
          // Displaying the loading overlay.
          // This prevents the user from submitting the form more than once.
          this.isLoading = true;

          this.userGroupsService
            .deleteUserGroup(this.selectedUserGroup.id)
            .then((response) => {
              if (response.status >= 200 || response.status < 300) {
                // Displaying toaster message.
                this.$toast.add({
                  severity: 'success',
                  summary: 'Success',
                  detail: 'The user group has been deleted.',
                  life: 3000
                });
              }

              // The server responded with a successful response.
              // Filtering out the recently deleted user to update the user interface.
              this.userGroups = this.userGroups.filter((userGroup) => {
                return userGroup.id !== this.selectedUserGroup.id;
              });

              this.selectedUserGroup = null;
            })
            .catch((error) => {
              // Displaying the errors to the user via toaster.
              for (const property in error.error.response.data.messages) {
                this.$toast.add({
                  severity: 'error',
                  summary: 'Error!',
                  detail: error.error.response.data.messages[property],
                  life: 3000
                });
              }
            })
            .finally(() => {
              // Disabling the loading overlay.
              this.isLoading = false;
            });
        }
      });
    },
    /**
     * Iterate through in error response and display each in a toast!
     * @param error axios error response object
     * @param altMessage Allow the users to optionally alter the Error Title
     */
    throwError(error, altMessage = null) {
      let message = 'Error!';
      if (altMessage !== null) {
        message = altMessage;
      }
      // Displaying the errors to the user via toaster.
      if (!error.error.response.data.message) {
        for (const property in error.error.response.data.messages) {
          this.$toast.add({
            severity: 'error',
            summary: message,
            detail: error.error.response.data.messages[property],
            life: 10000
          });
        }
      } else {
        this.$toast.add({
          severity: 'error',
          summary: message,
          detail: error.error.response.data.message,
          life: 10000
        });
      }
    },
    /**
     * Forces components with :key="componentKey" (the picklists) to re-render when called.
     */
    forceRerender() {
      this.componentKey += 1;
    },
    /**
     * Re-queries the user groups model to get the updated user groups after an add or delete.
     */
    refreshUserGroups() {
      this.userGroupsService.readUserGroups().then((response) => {
        this.userGroups = response.data;
        this.pickListGroups = [];
        this.userGroups.forEach((group) => {
          // noinspection JSUnresolvedReference
          this.pickListGroups.push(this.getPicklistByGroupID(group.id));
        });
        this.forceRerender();
      });
    },

    /**
     * Resets the custom validators.
     */
    resetCustomValidations() {
      this.userGroupAlreadyExists = false;
    },

    /**
     * Shows the new user group dialog.
     */
    showNewUserGroupDialog() {
      this.newUserGroup = {};
      this.isSubmitted = false;
      this.isSubmitting = false;
      this.createUserGroupDialog = true;
    },

    /**
     * Hides the new user group dialog.
     */
    hideNewUserGroupDialog() {
      this.createUserGroupDialog = false;
    },

    /**
     * Creates the new user group.
     * @returns {Promise<void>}
     */
    async createNewUserGroup() {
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

      if (this.userGroups.filter((userGroup) => this.newUserGroup.name === userGroup.name).length > 0) {
        this.userGroupAlreadyExists = true;
        this.isSubmitting = false;
        return;
      }

      this.isLoading = true;

      this.userGroupsService
        .createUserGroup(this.newUserGroup)
        .then((response) => {
          this.userGroups.push(response.data);

          // Displaying toaster message.
          this.$toast.add({
            severity: 'success',
            summary: 'Success',
            detail: 'The user group has been created.',
            life: 3000
          });
          this.createUserGroupDialog = false;
        })
        .catch((error) => {
          // Displaying the errors to the user via toaster.
          for (const property in error.error.response.data.messages) {
            this.$toast.add({
              severity: 'error',
              summary: 'Error!',
              detail: error.error.response.data.messages[property],
              life: 3000
            });
          }
        })
        .finally(() => {
          // Re-enabling the form buttons.
          this.isSubmitting = false;
          // Disabling the loading overlay.
          this.isLoading = false;
        });
    },

    /**
     * Fetches the user groups data from the server.
     * @returns {Promise<void>}
     */
    async fetchUserGroupData() {
      await this.userGroupsService.readUserGroups().then((response) => {
        this.userGroups = response.data;
      });

      await this.userGroupPermissionsService.readUserGroupPermissions().then((response) => {
        this.userGroupPermissions = response.data;
      });

      await this.PermissionsService.readPermissions().then((response) => {
        this.permissions = response.data;
      });
    },

    /**
     * Handles the event when the user group is selected.
     * @param userGroup
     */
    userGroupSelected(userGroup) {
      this.listUpdated = true;
      this.deleteDisabled = true;
      if (!userGroup) {
        this.selectedUserGroupPermissions = [[], []];
        return;
      }

      // noinspection JSUnresolvedVariable
      if (userGroup.user_count === 0) {
        this.deleteDisabled = false;
      }

      let userGroupPermissionsFiltered = this.userGroupPermissions.filter((permission) => {
          return permission.user_group_id === userGroup.id;
        }),
        assigned = [],
        available = [];

      userGroupPermissionsFiltered.forEach((userGroupPermission) => {
        assigned.push(
          this.permissions
            .filter((permission) => {
              return userGroupPermission.permission_id === permission.id;
            })
            .pop()
        );
      });

      this.permissions.forEach((permission) => {
        if (
          assigned.filter((assignedPermission) => {
            return assignedPermission.id === permission.id;
          }).length === 0
        ) {
          available.push(permission);
        }
      });

      this.selectedUserGroupAssignedCount = assigned.length;
      this.selectedUserGroupPermissions = [available, assigned];
    }
  },

  /**
   * Code placed in this method will be automatically executed upon the component being mounted in the DOM.
   */
  async mounted() {
    // Checking to see if the user has the permission to view this route.
    if (!AppState.currentUser.hasPermission('admin.user.group.manage')) {
      await this.$router.push('/');
      return;
    }
    await this.fetchUserGroupData();
  },

  /* Defines the watchers for this component. */
  watch: {
    /**
     * Handles the user group selected event.
     * @param userGroup
     */
    selectedUserGroup(userGroup) {
      this.userGroupSelected(userGroup);
    },

    /**
     * Handles when a user group permission is selected.
     * @param permissions
     */
    selectedUserGroupPermissions(permissions) {
      if (this.listUpdated) {
        this.listUpdated = false;
        return;
      }

      if (this.selectedUserGroupAssignedCount === permissions[1].length) {
        return;
      }

      this.isLoading = true;
      this.userGroupPermissionsService
        .updateUserGroupPermission(this.selectedUserGroup.id, {
          permissions: permissions[1].map((permission) => permission.id)
        })
        .then((response) => {
          if (response.status >= 200 || response.status < 300) {
            this.fetchUserGroupData().then(() => {
              this.userGroupSelected(this.selectedUserGroup);
            });

            // Displaying toaster message.
            this.$toast.add({
              severity: 'success',
              summary: 'Success',
              detail: 'The user group permissions have been updated.',
              life: 3000
            });
          }
        })
        .catch((error) => {
          // Displaying the errors to the user via toaster.
          for (const property in error.error.response.data.messages) {
            this.$toast.add({
              severity: 'error',
              summary: 'Error!',
              detail: error.error.response.data.messages[property],
              life: 3000
            });
          }
        })
        .finally(() => {
          // Disabling the loading overlay.
          this.isLoading = false;
        });
    }
  },
  /* Computed properties for this component. */
  computed: {
    /**
     * Returns the user guide title for the Manage User Groups page.
     * @returns {string} The user guide title.
     */
    userGuideTitle() {
      return `<i class="pi pi-info-circle mr-2"></i>View the <em style="font-weight: bold">Manage User Groups</em> page user guide.`;
    },
    /**
     * Returns the user guide content for the Manage User Groups page.
     * @returns {string} The user guide message.
     */
    userGuideContent() {
      return `
          <div style="margin-top: 0.8em;">
          <p class="mb-3">This page allows you to create new user groups and assign permissions to any of the user groups.</p>
          <p style="margin-bottom: 1em;">
              <strong>How to use this page:</strong>
            </p>
          <ul style="margin-left: 1.5rem; list-style-type: disc;">
            <li style="margin-bottom: 0.5em;margin-left: 1em;">
                <strong>Creating a New User Group:</strong> Click the "New User Group" button to open the 'New User Group' dialog. Fill in the required fields (Name) and click "Save" to add the new user group.
              </li>
            <li style="margin-bottom: 0.5em;margin-left: 1em;">
                <strong>Assigning Permissions:</strong> Click on a user group from the "User Group" list on the left. Use the picklist on the right to move permissions between the "Available" and "Assigned" lists. Changes are saved automatically.
              </li>
            </ul>
            <p class="mt-4 mb-2">
              <strong>Note:</strong> Keep in mind that modifying permissions can affect user access and functionality within the application. Ensure that you understand the implications of the changes you make. If unsure, please reach out to the SAIT team.
            </p>
          </div>
      `;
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
    <UserGuide
      fieldID="manage_user_groups_page_user_guide"
      :display="userGuideTitle"
      :content="userGuideContent" />
    <div class="row mt-4">
      <div class="col-12">
        <Card>
          <template
            #title
            v-if="AppState.currentUser.hasPermissions(['admin.user.group.manage', 'admin.user.group.read'])">
            <div class="row">
              <div class="col-12">
                <SAButton
                  label="New User Group"
                  fieldID="new_user_group_btn"
                  buttonType="button"
                  severity="primary"
                  :fullWidth="false"
                  :hasWhiteBackground="false"
                  @click="showNewUserGroupDialog"
                  icon="pi pi-plus"
                  iconPos="left"
                  customStyle="font-size: 1rem; max-width: 215px;" />
              </div>
            </div>
          </template>
          <template #content>
            <div class="row">
              <div class="col-md-4 col-12">
                <h2 class="white_hr">User Group</h2>
                <SAListbox
                  :modelValue="selectedUserGroup"
                  :options="userGroups"
                  optionLabel="name"
                  :optionValue="(option) => option"
                  dataKey="id"
                  :hasWhiteBackground="false"
                  scrollHeight="500px"
                  @update:modelValue="selectedUserGroup = $event">
                  <template #option="slotProps">
                    <!--suppress JSUnresolvedReference -->
                    <div v-if="slotProps.option.name">
                      {{ slotProps.option.name }} ({{ slotProps.option.user_count }})
                    </div>
                  </template>
                </SAListbox>
              </div>
              <div class="col-md-8 col-12 mt-4 mt-md-0">
                <h2 class="white_hr">Permissions</h2>
                <SAPickList
                  :modelValue="selectedUserGroupPermissions"
                  dataKey="id"
                  :hasWhiteBackground="false"
                  :showSourceHeader="true"
                  :showSourceControls="false"
                  :showTargetHeader="true"
                  :showTargetControls="false"
                  :withSecondaryColors="true"
                  scrollHeight="500px"
                  @update:modelValue="selectedUserGroupPermissions = $event">
                  <template #sourceheader> Available</template>
                  <template #targetheader> Assigned</template>
                  <template #option="slotProps">
                    {{ slotProps.option.label }}
                  </template>
                </SAPickList>
              </div>
            </div>
          </template>
          <template
            #footer
            v-if="AppState.currentUser.hasPermissions(['admin.user.group.manage', 'admin.user.group.delete'])">
            <div class="row mt-4">
              <div class="col-12">
                <SAButton
                  label="Delete User Group"
                  fieldID="deleteNewUserGroupButton"
                  buttonType="button"
                  severity="primary"
                  :fullWidth="false"
                  :hasWhiteBackground="false"
                  @click="deleteUserGroup"
                  :disabled="deleteDisabled"
                  icon="pi pi-trash"
                  iconPos="left"
                  customStyle="max-width: 215px; font-size: 1rem;" />
              </div>
            </div>
          </template>
        </Card>
      </div>
    </div>
  </Fluid>

  <!-- Sadly I am a fan of the dirty state.  -->
  <SADialog
    v-model:visible="createUserGroupDialog"
    header="New User Group"
    :modal="true"
    :breakpoints="dialogBreakpoints"
    @closed="v$.$reset()">
    <Fluid>
      <div class="row">
        <div class="col-12 field mt-4">
          <SAInputText
            :modelValue="newUserGroup.name"
            fieldID="newUserGroupName"
            label="Name"
            inputType="text"
            :hasWhiteBackground="false"
            :disabled="isSubmitting"
            :float-the-label="true"
            :hasError="isSubmitted && (v$.newUserGroup.name.$error || userGroupAlreadyExists)"
            :autofocus="true"
            @update:modelValue="newUserGroup.name = $event"
            @update:isError="v$.newUserGroup.name.$reset() && resetCustomValidations"
            @update:validate="this.v$.newUserGroup.name.$touch()" />
        </div>
      </div>
    </Fluid>
    <template #footer>
      <SAButton
        label="Cancel"
        fieldID="cancelNewUserGroupButton"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="hideNewUserGroupDialog"
        :disabled="isSubmitting"
        icon="pi pi-times"
        iconPos="left"
        customStyle="max-width: 180px;" />
      <SAButton
        label="Save"
        fieldID="saveNewUserGroupButton"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="createNewUserGroup"
        :disabled="isSubmitting"
        icon="pi pi-save"
        iconPos="left"
        customStyle="max-width: 180px;" />
    </template>
  </SADialog>

  <ConfirmPopup />
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
