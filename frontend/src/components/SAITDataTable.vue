// Provides the blank component view. // @version 2.0.0_299_625cca8_2025-04-22_14:30:45

<script>
import PageTitleManager from '@/composables/PageTitleManager.js'
import Toast from 'primevue/toast'
import InputText from 'primevue/inputtext'
import IconField from 'primevue/iconfield'
import InputIcon from 'primevue/inputicon'
import DataTable from 'primevue/datatable'
import Column from 'primevue/column'
import { FilterMatchMode } from '@primevue/core/api'
import Fluid from 'primevue/fluid'
import PVDialog from 'primevue/dialog'
import FloatLabel from 'primevue/floatlabel'
import Card from 'primevue/card'
import SATextInput from "@/components/standard/SATextInput.vue";
import useVuelidate from '@vuelidate/core'
import {requiredWithFieldName} from "@/composables/ValidationHelpers.js";
import {toastError, toastSuccess, toastUserError} from "@/composables/ToastHandlers.js";
import {alpha} from "@vuelidate/validators";

export default {
  // Name of the component.
  name: 'SAITDataTable',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return { v$: useVuelidate() }
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SAIT Data Table',
      showDialog: false,
      loading: false,
      email: '',
      emailErrorMessages: [],
      // dummy data for a users table
      users: [
        { id: 1, name: 'John Doe', email: 'johndoe@localhost.com', status: 'Active' },
        { id: 2, name: 'Jane Doe', email: 'janedoe@localhost.com', status: 'Inactive' },
        { id: 3, name: 'John Smith', email: 'johnsmith@localhost.com', status: 'Active' },
        { id: 4, name: 'Jane Smith', email: 'janesmite@localhost.com', status: 'Active' },
        { id: 5, name: 'John Johnson', email: 'johnjohnson@localhost.com', status: 'Active' },
        { id: 6, name: 'Jane Johnson', email: 'janejohnson@localhost.com', status: 'Inactive' },
        { id: 7, name: 'Matthew Brown', email: 'matthewbrown@localhost.com', status: 'Active' },
        { id: 8, name: 'Michelle Black', email: 'michelleblack@localhost.com', status: 'Active' },
        { id: 9, name: 'Michael White', email: 'michaelwhite@localhost.com', status: 'Active' },
        { id: 10, name: 'Megan Green', email: 'megangreen@localhost.com', status: 'Active' },
        { id: 11, name: 'Morgan Blue', email: 'morganblue@localhost.com', status: 'Active' },
        { id: 12, name: 'Todd Blue', email: 'toddblue@localhost.com', status: 'Active' },
        { id: 13, name: 'Brenda Blue', email: 'brendablue@localhost.com', status: 'Active' },
        { id: 14, name: 'Justin Red', email: 'justinred@localhost.com', status: 'Active' }
      ],
      filters: {
        global: { value: null, matchMode: FilterMatchMode.CONTAINS },
        name: { value: null, matchMode: FilterMatchMode.STARTS_WITH },
        email: { value: null, matchMode: FilterMatchMode.CONTAINS },
        status: { value: null, matchMode: FilterMatchMode.EQUALS }
      },
      selectedUser: null,
      username: '',
      usernameErrorMessages: []
    }
  },

  /* Props */
  props: {},

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Card,
    FloatLabel,
    Toast,
    DataTable,
    Column,
    InputText,
    IconField,
    InputIcon,
    Fluid,
    PVDialog,
    SATextInput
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
        alpha: alpha,
      }
    }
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
      this.showDialog = true
    },
    /**
     * Closes the dialog.
     */
    closeTheDialog() {
      this.showDialog = false
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches the email input and updates the error messages accordingly.
     */
    email() {
      this.v$.email.$touch()
      this.emailErrorMessages = [] // Clear the error messages array
      if (this.v$.email.requiredWithFieldName.$invalid) {
        this.emailErrorMessages.push(this.v$.email.requiredWithFieldName.$message)
      }
    },
    /**
     * Watches the username input and updates the error messages accordingly.
     */
    username() {
      this.v$.username.$touch()
      if (this.v$.username.requiredWithFieldName.$invalid) {
        this.usernameErrorMessages.push(this.v$.username.requiredWithFieldName.$message)
      }
      if (this.v$.username.alpha.$invalid) {
        this.usernameErrorMessages.push(this.v$.username.alpha.$message)
      }
    }
  }
}
</script>

<template>
  <Fluid>
    <DataTable
      :value="users"
      v-model:filters="filters"
      v-model:selection="selectedUser"
      :paginator="true"
      data-key="id"
      selection-mode="single"

      :rows="10"
      :row-hover="true"
      :rowsPerPageOptions="[5, 10, 20]"
    >
      <template #header>
        <div class="row d-flex justify-content-between align-items-center">
          <div class="col">
            <button
              :disabled="loading"
              type="button"
              class="btn btn-secondary"
              @click="openTheDialog"
            >
              <i class="pi pi-plus mr-2" /> Open Dialog
            </button>
          </div>
          <div class="col">
            <IconField>
              <InputIcon>
                <i class="pi pi-search" />
              </InputIcon>
              <InputText
                v-model="filters['global'].value"
                placeholder="Keyword Search"
                style="min-width: 200px"
              />
            </IconField>
          </div>
        </div>
      </template>
      <template #empty> No users found.</template>
      <Column field="id" header="ID" :sortable="true"></Column>
      <Column field="name" header="Name" :sortable="true"></Column>
      <Column field="email" header="Email" :sortable="true"></Column>
      <Column field="status" header="Status" :sortable="true"></Column>
    </DataTable>
  </Fluid>
  <PVDialog
    v-model:visible="showDialog"
    header="Dialog Title"
    :modal="true"
    :closable="true"
    :style="{ width: '75rem' }"
    :breakpoints="{ '1199px': '75vw', '575px': '90vw' }"
  >
    <template #header>
      <span>Dialog Title</span>
    </template>
    <p class="m-0">
      Directly using InputText and other components causes some styles
      like outline colors to break. So one solution to this
      is to use a Card component within a Dialog and styles
      will work as before.
    </p>
    <div class="row">
      <div class="col">
        <Card class="p-2 p-md-4 py-5">
          <template #content>
            <div class="row">
              <div class="col">
                <Fluid>
                  <FloatLabel>
                    <InputText
                      id="email"
                      v-model="email"
                      placeholder=""
                      @focus="emailErrorMessages = []"
                      @blur="this.v$.email.$touch()"
                    />
                    <label for="email">Email</label>
                    <template v-if="emailErrorMessages.length > 0">
                      <small
                          v-for="(errorMessage, index) in emailErrorMessages"
                          :key="index"
                          class="p-error d-block mt-2 mb-2"
                      >{{ errorMessage }}</small>
                    </template>
                  </FloatLabel>
                </Fluid>
              </div>
            </div>
            <div class="row mt-4">
              <div class="col">
                <button
                  :disabled="loading"
                  type="button"
                  class="btn btn-secondary"
                  @click="closeTheDialog"
                >
                  <i class="pi pi-plus mr-2" /> Submit
                </button>
              </div>
            </div>
          </template>
        </Card>
      </div>
    </div>
    <div class="flex items-center gap-4 mb-4">
      <SATextInput v-model="this.username"
                   :hasError="this.usernameErrorMessages.length > 0"
                   :disabled="this.loading"
                   label="Username"
                   :on-white-background="false"
                   :errorMessage="this.v$.username.$errors[0]?.$message || 'An error occurred'"
                   @update:isError="this.usernameErrorMessages = []"/>
    </div>
    <template #footer>
      <button :disabled="loading" type="button" class="btn btn-secondary" @click="closeTheDialog">
        <i class="pi pi-times mr-2" /> Cancel
      </button>
      <button
        :disabled="loading"
        type="button"
        class="btn btn-secondary"
        @click="closeTheDialog"
        :autofocus="true"
      >
        <i class="pi pi-save mr-2" /> Save
      </button>
    </template>
  </PVDialog>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
