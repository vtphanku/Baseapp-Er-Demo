// Provides the main view for the application.
// @version 2.0.0_278_862a435_2025-04-07_15:12:32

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
/* Brand color are already imported into the following files and are available using CSS variables
 * and PrimeVue\'s $dt utility. Example usage:
 * 1) With CSS variables: var(--p-maroon-500);
 * 2) With JS using PrimeVue\'s $dt utility: $dt('maroon-500');
 */
@import './assets/css/root-design-tokens.css';
@import './assets/css/primevue-vt-theme.css';
@import './assets/css/application-theme.css';
@import './assets/css/datatables.css';

textarea {
  min-height: 250px;
}
</style>
