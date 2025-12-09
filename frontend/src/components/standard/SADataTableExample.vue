// Provides the DataTable Example component. // @version 2.3.1_802_f1ed596_2025-12-09_13:03:15

<script>
import Toast from 'primevue/toast';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import {FilterMatchMode} from '@primevue/core/api';
import Fluid from 'primevue/fluid';
import Card from 'primevue/card';
import useVuelidate from '@vuelidate/core';
import {requiredWithFieldName} from '@/composables/ValidationHelpers.js';
import {toastError, toastSuccess, toastUserError} from '@/composables/ToastHandlers.js';
import {alpha} from '@vuelidate/validators';
import SAIconField from '@/components/standard/SAIconField.vue';
import SAInputText from '@/components/standard/SAInputText.vue';
import SAButton from '@/components/standard/SAButton.vue';
import SADialog from '@/components/standard/SADialog.vue';

/*
Usage:

data() {
  return {
paginatorTemplate: {
          '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
          '768px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
          '992px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
          default:
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
        }
        pcPaginatorOptions: {
          pcPaginator: {
            root: {
              style:
                'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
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
              style:
                'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
            }
          }
        },

  }
<DataTable
      :value="users"
      v-model:filters="filters"
      v-model:selection="selectedUser"
      :paginator="true"
      :rowsPerPageOptions="[5, 10, 20]"
	:paginatorTemplate="{ ...paginatorTemplate }"
      data-key="id"
      selection-mode="single"
      :rows="10"
      :row-hover="true"
      :pt="pcPaginatorOptions"
    >
      <template #header>
        <div class="row d-flex justify-content-between align-items-center">
          <div class="col-12 col-md-6 d-flex justify-content-start">
            <SAButton
              :modelValue="showDialog"
              :loading="loading"
              label="Open Dialog"
              fieldID="open_dialog_button"
              buttonType="button"
              severity="secondary"
              icon="pi pi-plus"
              icon-pos="left"
              @click="openTheDialog"
              custom-style="max-width: 200px"
            />
          </div>
          <div class="col-12 col-md-6 mt-4 mt-md-0">
            <SAIconField
              v-model="filters['global'].value"
              placeholder="Keyword Search"
              label="Keyword Search"
              fieldID="datatable_search_field_1"
              :hasWhiteBackground="false"
              :maxWidth="true"
            />
          </div>
        </div>
      </template>
      <template #empty> No users found.</template>
      <Column field="id" header="ID" :sortable="true"></Column>
      <Column field="name" header="Name" :sortable="true"></Column>
      <Column field="email" header="Email" :sortable="true"></Column>
      <Column field="status" header="Status" :sortable="true"></Column>
    </DataTable>
 */

export default {
  // Name of the component.
  name: 'SADataTable',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {v$: useVuelidate()};
  },

  /** Created **/
  created() {
    if (this.showJumpToPageInput) {
      this.theShowJumpToPageInput = this.showJumpToPageInput;
    } else {
      this.theShowJumpToPageInput = false;
    }
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      showDialog: false,
      loading: false,
      email: '',
      emailErrorMessages: [],
      // dummy data for a users table
      users: [
        {id: 1, name: 'John Doe', email: 'johndoe@localhost.com', status: 'Active'},
        {id: 2, name: 'Jane Doe', email: 'janedoe@localhost.com', status: 'Inactive'},
        {id: 3, name: 'John Smith', email: 'johnsmith@localhost.com', status: 'Active'},
        {id: 4, name: 'Jane Smith', email: 'janesmite@localhost.com', status: 'Active'},
        {id: 5, name: 'John Johnson', email: 'johnjohnson@localhost.com', status: 'Active'},
        {id: 6, name: 'Jane Johnson', email: 'janejohnson@localhost.com', status: 'Inactive'},
        {id: 7, name: 'Matthew Brown', email: 'matthewbrown@localhost.com', status: 'Active'},
        {id: 8, name: 'Michelle Black', email: 'michelleblack@localhost.com', status: 'Active'},
        {id: 9, name: 'Michael White', email: 'michaelwhite@localhost.com', status: 'Active'},
        {id: 10, name: 'Megan Green', email: 'megangreen@localhost.com', status: 'Active'},
        {id: 11, name: 'Morgan Blue', email: 'morganblue@localhost.com', status: 'Active'},
        {id: 12, name: 'Todd Blue', email: 'toddblue@localhost.com', status: 'Active'},
        {id: 13, name: 'Brenda Blue', email: 'brendablue@localhost.com', status: 'Active'},
        {id: 14, name: 'Justin Red', email: 'justinred@localhost.com', status: 'Active'}
      ],
      filters: {
        global: {value: null, matchMode: FilterMatchMode.CONTAINS},
        name: {value: null, matchMode: FilterMatchMode.STARTS_WITH},
        email: {value: null, matchMode: FilterMatchMode.CONTAINS},
        status: {value: null, matchMode: FilterMatchMode.EQUALS}
      },
      selectedUser: null,
      username: '',
      usernameErrorMessages: [],
      pcPaginatorOptions: {
        pcPaginator: {
          paginatorContainer: {
            style: 'border-bottom: none;'
          },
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
      },
      paginatorTemplate: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
        '768px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        '992px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
      },
      paginatorTemplateWithJumpToPageInput: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown JumpToPageInput',
        '768px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        '992px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput'
      },
      expandedRows: {},
      theShowJumpToPageInput: false
    };
  },

  /* Props */
  props: {
    showJumpToPageInput: {
      type: Boolean,
      default: false
    }
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAButton,
    SAInputText,
    SAIconField,
    Card,
    Toast,
    DataTable,
    Column,
    Fluid,
    SADialog
  },
  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true
  },
  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      email: {
        requiredWithFieldName: requiredWithFieldName('Email')
      },
      username: {
        requiredWithFieldName: requiredWithFieldName('Username'),
        alpha: alpha
      }
    };
  },
  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastSuccess,
    /** @inheritDoc **/
    toastUserError,
    /**
     * Shows the dialog.
     */
    openTheDialog() {
      this.showDialog = true;
    },
    /**
     * Closes the dialog.
     */
    closeTheDialog() {
      this.showDialog = false;
    },
    /**
     * Handles the row expansion event.
     * @param {Object} event - The event object.
     */
    onRowExpand(event) {
      this.$toast.add({severity: 'info', summary: 'Product Expanded', detail: event.data.name, life: 3000});
    },
    /**
     * Handles the row collapse event.
     * @param {Object} event - The event object.
     */
    onRowCollapse(event) {
      this.$toast.add({severity: 'success', summary: 'Product Collapsed', detail: event.data.name, life: 3000});
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches the email input and updates the error messages accordingly.
     */
    email() {
      this.v$.email.$touch();
      this.emailErrorMessages = []; // Clear the error messages array
      if (this.v$.email.requiredWithFieldName.$invalid) {
        this.emailErrorMessages.push(this.v$.email.requiredWithFieldName.$message);
      }
    },
    /**
     * Watches the username input and updates the error messages accordingly.
     */
    username() {
      this.v$.username.$touch();
      if (this.v$.username.requiredWithFieldName.$invalid) {
        this.usernameErrorMessages.push(this.v$.username.requiredWithFieldName.$message);
      }
      if (this.v$.username.alpha.$invalid) {
        this.usernameErrorMessages.push(this.v$.username.alpha.$message);
      }
    },
    /**
     * Watches the showJumpToPageInput prop and updates the dialog visibility accordingly.
     */
    showJumpToPageInput() {
      this.theShowJumpToPageInput = this.showJumpToPageInput;
    }
  }
};
</script>

<template>
  <Fluid>
    <DataTable
      :value="users"
      v-model:filters="filters"
      v-model:selection="selectedUser"
      v-model:expandedRows="expandedRows"
      @rowExpand="onRowExpand"
      @rowCollapse="onRowCollapse"
      :paginator="true"
      :rowsPerPageOptions="[25, 50, 100]"
      :paginatorTemplate="theShowJumpToPageInput ? {...paginatorTemplateWithJumpToPageInput} : {...paginatorTemplate}"
      data-key="id"
      selection-mode="single"
      :rows="25"
      :row-hover="true"
      :pt="pcPaginatorOptions">
      <template #header>
        <div class="row d-flex justify-content-between align-items-center">
          <div class="col-12 col-md-6 d-flex justify-content-start">
            <SAButton
              :modelValue="showDialog"
              :loading="loading"
              label="Open Dialog"
              fieldID="open_dialog_button"
              buttonType="button"
              severity="secondary"
              icon="pi pi-plus"
              icon-pos="left"
              @click="openTheDialog"
              custom-style="max-width: 200px" />
          </div>
          <div class="col-12 col-md-6 mt-4 mt-md-0">
            <SAIconField
              v-model="filters['global'].value"
              placeholder="Keyword Search"
              label="Keyword Search"
              fieldID="datatable_search_field_1"
              :hasWhiteBackground="false"
              :maxWidth="true"
              :showLabel="false" />
          </div>
        </div>
      </template>
      <template #empty> No users found.</template>
      <Column
        expander
        style="width: 5rem" />
      <Column
        field="id"
        header="ID"
        :sortable="true"></Column>
      <Column
        field="name"
        header="Name"
        :sortable="true"></Column>
      <Column
        field="email"
        header="Email"
        :sortable="true">
        <template #filter="{filterModel, filterCallback}">
          <SAInputText
            :modelValue="filterModel.value"
            type="text"
            @input="filterCallback()"
            placeholder="Search by email" />
        </template>
      </Column>
      <Column
        field="status"
        header="Status"
        :sortable="true"></Column>
      <template #expansion="slotProps">
        <div class="expansion-content">
          <div><strong>ID:</strong> {{ slotProps.data.id }}</div>
          <div><strong>Email:</strong> {{ slotProps.data.email }}</div>
          <div><strong>Status:</strong> {{ slotProps.data.status }}</div>
          <SAButton
            label="Send Email"
            buttonType="button"
            severity="secondary"
            :fullWidth="false"
            :hasWhiteBackground="false"
            @click="showDialog = true"
            icon="pi pi-send"
            iconPos="left"
            :data-id="slotProps.data.id" />
        </div>
      </template>
    </DataTable>
  </Fluid>
  <SADialog
    :visible="showDialog"
    fieldID="example_dialog_1"
    header="Dialog Title"
    :modal="true"
    :closable="true"
    style="width: 75rem"
    @update:visible="showDialog = $event">
    <template #header>
      <span>Dialog Title</span>
    </template>
    <p class="m-0">
      Directly using InputText and other components causes some styles like outline colors to break. So one solution to
      this is to use a Card component within a Dialog and styles will work as before.
    </p>
    <div class="row">
      <div class="col">
        <Card class="p-2 p-md-4 py-5">
          <template #content>
            <div class="row">
              <div class="col">
                <Fluid>
                  <SAInputText
                    label="Email"
                    fieldID="email_field_id"
                    type="text"
                    :hasError="false"
                    :hasWhiteBackground="false" />
                </Fluid>
              </div>
            </div>
            <div class="row mt-4">
              <div class="col">
                <button
                  :disabled="loading"
                  type="button"
                  class="btn btn-secondary"
                  @click="closeTheDialog">
                  <i class="pi pi-plus mr-2" /> Submit
                </button>
              </div>
            </div>
          </template>
        </Card>
      </div>
    </div>
    <div class="flex items-center gap-4 mb-4">
      <SAInputText
        label="Username"
        fieldID="username"
        type="text"
        :hasError="false"
        :hasWhiteBackground="false" />
    </div>
    <template #footer>
      <button
        :disabled="loading"
        type="button"
        class="btn btn-secondary"
        @click="closeTheDialog">
        <i class="pi pi-times mr-2" /> Cancel
      </button>
      <button
        :disabled="loading"
        type="button"
        class="btn btn-secondary"
        @click="closeTheDialog"
        :autofocus="true">
        <i class="pi pi-save mr-2" /> Save
      </button>
    </template>
  </SADialog>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
