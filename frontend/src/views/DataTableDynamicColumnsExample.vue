/**
* Provides a Datatable dynamic column example.
* @author Joseph Pahl - phanku@vt.edu
* @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
*/

<template>
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <h1>Data Table Dynamic</h1>
      </div>
    </div>
    <div class="row">
      <div class="col">
        <DataTable :value="users" responsiveLayout="scroll">
          <Column v-for="col of columns" :field="col.field" :header="col.header" :key="col.field"></Column>
        </DataTable>
      </div>
    </div>
  </div>
</template>

<script>
// @see https://www.primefaces.org/primevue/#/datatable
// @see https://www.primefaces.org/primevue/#/datatable/dynamiccolumns
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import UsersService from "@/services/UsersService";
import UserGroupsService from "@/services/UserGroupsService";

export default {
  name: 'DataTableDynamicColumnsExample',
  userGroupsService: null,
  usersService: null,
  components: { DataTable, Column },
  created() {
    this.usersService = new UsersService();
    this.userGroupsService = new UserGroupsService();
  },
  mounted() {
    this.usersService.readUsers().then((response) => {
      this.users = response.data;
    });
  },
  props: {},
  data() {
    return {
      users: [],
      options: {},
      columns: [
        {
          header: 'ID',
          field: 'id',
        },
        {
          header: "PID",
          field: 'pid',
        },
        {
          header: 'First Name',
          field: 'first_name',
        },
        {
          header: 'User Group',
          field: 'user_group_name',
        },
        {
          header: 'Last Name',
          field: 'last_name',
        },
        {
          header: 'Last Login',
          field: 'last_login',
        },
        {
          header: 'Created By',
          field: 'created_by',
        }
      ]
    }
  },
  computed: {},
  methods: {
  }
};
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>
@import "../assets/scss/hr";

h1 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}
</style>
