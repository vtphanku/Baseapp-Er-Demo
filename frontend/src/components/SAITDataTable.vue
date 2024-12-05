// Provides the blank component view.
// @version 1.7.1_229_c0bd96a_2024-12-05_14:21:32

<script>
import PageTitleManager from '@/composables/PageTitleManager.js';
import Toast from 'primevue/toast';
import InputText from 'primevue/inputtext';
import IconField from "primevue/iconfield";
import InputIcon from "primevue/inputicon";
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import {FilterMatchMode} from '@primevue/core/api';

export default {
  // Name of the component.
  name: 'SAITDataTable',

  /** Setup **/
  setup() {
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  /** Mounted **/
  async mounted() {
  },

  /** Data **/
  data() {
    return {
      pageTitle: 'SAIT Data Table',
      showDialog: false,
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
        {id: 14, name: 'Justin Red', email: 'justinred@localhost.com', status: 'Active'},
      ],
      filters: {
        global: { value: null, matchMode: FilterMatchMode.CONTAINS },
        name: { value: null, matchMode: FilterMatchMode.STARTS_WITH },
        email: { value: null, matchMode: FilterMatchMode.CONTAINS },
        status: { value: null, matchMode: FilterMatchMode.EQUALS },
      }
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
    Toast,
    DataTable,
    Column,
    InputText,
    IconField,
    InputIcon
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {}
}
</script>

<template>
  <div class="card p-2 p-md-4 py-5 flex justify-center">
    <DataTable :value="users"
               v-model:filters="filters"
               :paginator="true"
               data-key="id"
               :rows="10"
               :rowsPerPageOptions="[5,10,20]">
      <template #header>
        <div class="flex justify-end">
          <IconField>
            <InputIcon>
              <i class="pi pi-search"/>
            </InputIcon>
            <InputText v-model="filters['global'].value" placeholder="Keyword Search" />
          </IconField>
        </div>
      </template>
      <template #empty> No users found.</template>
      <Column field="id" header="ID" :sortable="true"></Column>
      <Column field="name" header="Name" :sortable="true"></Column>
      <Column field="email" header="Email" :sortable="true"></Column>
      <Column field="status" header="Status" :sortable="true"></Column>
    </DataTable>
  </div>
  <Toast position="top-left"/>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
