/**
* Provides the loading overlay for the entire application.
* @author Joseph Pahl - phanku@vt.edu
* @version 1.5.2_193_74a2082_2024-04-23_15:54:07
*/

<template>
  <Loading :is-full-page="loadingOverlayConfig.fullPage"
           :height="loadingOverlayConfig.iconHeight"
           :width="loadingOverlayConfig.iconWidth"
           :color="loadingOverlayConfig.color"
           :loader="loadingOverlayConfig.loader"
           :background-color="loadingOverlayConfig.backgroundColor">
  </Loading>
</template>

<script>
// @see https://www.npmjs.com/package/vue-loading-overlay
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/css/index.css';

/**
 * Provides the manage users view.
 */
export default {
  name: "SALoadingOverlay",
  components: {
    Loading
  },
  data() {
    return {
      loadingOverlayConfig: {
        // Determines if the component is communicating with server and if the loading overlay should be displayed.
        fullPage: true,
        iconHeight: 128,
        iconWidth: 128,
        color: '#c64600',
        loader: 'spinner',
        backgroundColor: '#f2f0f2',
      }
    }
  }
}
</script>
