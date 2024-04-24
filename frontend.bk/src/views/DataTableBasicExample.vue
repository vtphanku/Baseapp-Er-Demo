/**
* Provides a Datatable basic example.
* @version 1.5.2_194_522564f_2024-04-24_11:58:18
*/

<template>
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h1>Data Table Basic</h1>
      </div>
    </div>
    <div class="row">
      <div class="col">
        <DataTable :value="userGroups" responsiveLayout="scroll">
          <Column field="id" header="Id"></Column>
          <Column field="name" header="Name"></Column>
          <Column field="created_at.date" header="Created"></Column>
          <Column field="created_by" header="Created By"></Column>
        </DataTable>
      </div>
    </div>
  </div>
</template>

<script>
// @see https://www.primefaces.org/primevue/#/datatable
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import UserGroupsService from "@/services/UserGroupsService";

export default {
  name: 'DataTableBasicExample',
  userGroupsService: null,
  components: { DataTable, Column },
  created() {
    this.userGroupsService = new UserGroupsService();
  },
  mounted() {
    this.userGroupsService.readUserGroups().then((response) => {
      this.userGroups = response.data;
    });
  },
  props: {},
  data() {
    return {
      pageTitle: "Data Table Basic",
      userGroups: [],
      options: {},
    }
  },
  computed: {},
  methods: {
  }
};
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>

</style>
