/**
* Provides the main app view using the Vue-Router.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.3.0_141_eb5e11b_2023-02-23_09:09:10
*/

<template>
  <router-view></router-view>
</template>

<script>
export default {
  name: 'App',
}
</script>

<style lang="scss">
@import 'primevue/resources/primevue.min.css';
@import 'primevue/resources/themes/bootstrap4-dark-blue/theme.css';
@import 'primeicons/primeicons.css';
@import '../../CIDSAF/frontend/src/assets/css/primevue-vt-theme.css';
@import './assets/css/application-theme.css';
</style>
