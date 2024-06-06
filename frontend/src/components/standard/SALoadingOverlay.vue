/** * Provides the loading overlay for the entire application. * @version 1.7.1_209_cec6e40_2024-05-21_15:42:30
0.1.0_196_a1702b4_2024-03-21_15:25:49 */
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
