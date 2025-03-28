// Provides the main view for the application.
// @version 1.7.2_229_d1df6d5_2025-03-28_09:38:44

<script>
export default {
  name: 'App'
}
</script>

<template>
  <router-view></router-view>
</template>

<style>
@import 'primeicons/primeicons.css';
@import './assets/css/primevue-vt-theme.css';
@import './assets/css/application-theme.css';
@import './assets/css/root-design-tokens.css';

textarea {
  min-height: 250px;
}
</style>
