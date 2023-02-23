/**
* Provides the main app view using the Vue-Router.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.3.0_138_9bfb524_2023-02-23_08:52:03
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
@import './assets/css/primevue-vt-theme.css';
@import './assets/css/application-theme.css';
</style>
