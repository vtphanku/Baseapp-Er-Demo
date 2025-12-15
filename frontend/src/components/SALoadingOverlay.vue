// Provides the loading overlay for the entire application.
// @version 2.4.0_807_efb0ea2_2025-12-15_16:06:57

<script>
// @see https://www.npmjs.com/package/vue-loading-overlay
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/css/index.css';

/**
 * Provides the manage users view.
 */
export default {
  name: 'SALoadingOverlay',
  components: {
    Loading
  },
  data() {
    return {
      active: true,
      loadingOverlayConfig: {
        // Determines if the component is communicating with server and if the loading overlay should be displayed.
        fullPage: true,
        iconHeight: 128,
        iconWidth: 128,
        color: '#c64600',
        loader: 'spinner',
        backgroundColor: '#f2f0f2'
      }
    };
  }
};
</script>

<template>
  <Loading
    v-model:active="active"
    :is-full-page="loadingOverlayConfig.fullPage"
    :height="loadingOverlayConfig.iconHeight"
    :width="loadingOverlayConfig.iconWidth"
    :color="loadingOverlayConfig.color"
    :loader="loadingOverlayConfig.loader"
    :background-color="loadingOverlayConfig.backgroundColor">
  </Loading>
</template>
