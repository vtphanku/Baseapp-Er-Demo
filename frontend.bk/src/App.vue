/**
* Provides the main app view using the Vue-Router.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.5.2_194_522564f_2024-04-24_11:58:18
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
