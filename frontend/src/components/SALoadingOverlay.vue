// Provides the loading overlay for the entire application.
// @version 1.5.2_194_522564f_2024-04-24_11:58:18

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
