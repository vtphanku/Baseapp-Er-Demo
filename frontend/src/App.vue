// Provides the main view for the application.
// @version 2.0.0_296_b6b0438_2025-04-18_14:50:09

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
@import './assets/css/base.css';
@import './assets/css/root-design-tokens.css';
@import './assets/css/primevue-vt-theme.css';
@import './assets/css/inputtext.css';
@import './assets/css/datepicker.css';
@import './assets/css/selectbutton.css';
@import './assets/css/application-theme.css';
@import './assets/css/datatables.css';

textarea {
  min-height: 250px;
}
</style>
