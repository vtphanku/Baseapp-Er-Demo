/**
* Provides the main app view using the Vue-Router.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.3.0_137_c506141_2023-02-22_15:53:52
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
@import 'primevue/resources/themes/bootstrap4-dark-blue/theme.css';
@import 'primeicons/primeicons.css';
@import './assets/css/primevue-vt-theme.css';
@import './assets/css/application-theme.css';
</style>
