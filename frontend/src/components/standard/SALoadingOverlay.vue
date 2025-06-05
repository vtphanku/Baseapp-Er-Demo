// Provides the loading overlay for the entire application. // @version 2.1.1_466_d53a188_2025-06-04_09:34:48
<script>
// @see https://www.npmjs.com/package/vue-loading-overlay
import Loading from 'vue-loading-overlay'
import 'vue-loading-overlay/dist/css/index.css'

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
    }
  }
}
</script>

<template>
  <Loading
    v-model:active="active"
    :is-full-page="loadingOverlayConfig.fullPage"
    :height="loadingOverlayConfig.iconHeight"
    :width="loadingOverlayConfig.iconWidth"
    :color="loadingOverlayConfig.color"
    :loader="loadingOverlayConfig.loader"
    :background-color="loadingOverlayConfig.backgroundColor"
  >
  </Loading>
</template>
