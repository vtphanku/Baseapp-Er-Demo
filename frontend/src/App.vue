/**
* Provides the main app view using the Vue-Router.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.0.0.RC1_077_ae4edd5_2022-08-31_14:30:25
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
@import 'primeflex/primeflex.min.css';
@import './assets/css/primevue-vt-theme.css';
@import 'primeicons/primeicons.css';
</style>
