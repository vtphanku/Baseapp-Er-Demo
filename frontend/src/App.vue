/**
* Provides the main app view using the Vue-Router.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.0.0.RC1_076_50b9812_2022-08-31_14:15:13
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
@import 'assets/scss/versionNumberBottom';
@import 'primevue/resources/primevue.min.css';
@import 'primeflex/primeflex.min.css';
@import './assets/css/primevue-vt-theme.css';
@import 'primeicons/primeicons.css';
</style>
