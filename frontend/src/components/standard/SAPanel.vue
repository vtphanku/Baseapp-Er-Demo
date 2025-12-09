// Provides an Panel. // * @version 2.3.1_802_f1ed596_2025-12-09_13:03:15
<script>
import Panel from 'primevue/panel';

/*
Usage:

<SAPanel
 	:header="enterHeaderValueHere"
 	:toggleable="true"
 	:collapsed="false
 	>"
 	<p>
 		lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a diam lectus. Sed
 		sit amet ipsum mauris.
 	</p>
</SAPanel>
*/

export default {
  // Name of the component.
  name: 'SAPanel',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {},

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {};
  },

  /* Props */
  props: {
    /**
     * The following props come directly from the Panel component in PrimeVue.
     */
    header: {type: String, default: null},
    toggleable: {type: Boolean, default: false},
    collapsed: {type: Boolean, default: false},
    toggleButtonProps: {type: Object, default: null},
    dt: {type: [null, Object], default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    unstyled: {type: Boolean, default: false}
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Panel
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {}
};
</script>

<template>
  <Panel
    header="Header"
    :toggleable="toggleable"
    :collapsed="collapsed"
    :toggleButtonProps="toggleButtonProps"
    :dt="dt"
    :pt="pt"
    :ptOptions="ptOptions"
    :unstyled="unstyled">
    <slot></slot>
  </Panel>
</template>

<style scoped></style>
