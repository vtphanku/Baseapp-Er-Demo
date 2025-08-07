// Provides the CopyToClipBoardIconButton component. // @version 2.2.2_570_14d5394_2025-08-07_13:44:08

<script>
import SAButton from '@/components/standard/SAButton.vue'

export default {
  // Name of the component.
  name: 'CopyToClipBoardIconButton',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {},

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {},

  /* Props */
  props: {
    /**
     * The fieldID is used to uniquely identify the button.
     * It is useful for testing and accessibility purposes.
     */
    fieldID: { type: String, default: '' },
    /**
     * The hasWhiteBackground prop is used to determine
     * if the button is being displayed on a white background.
     */
    hasWhiteBackground: { type: Boolean, default: false },
  },

  /* Emits */
  emits: ['click'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAButton
  },

  /* Methods */
  methods: {
    /**
     * This method is called when the button is clicked.
     * It emits a 'click' event to the parent component.
     */
    handleClick(event) {
      this.$emit('click', event)
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <SAButton
    label=""
    :fieldID="fieldID"
    buttonType="button"
    severity="secondary"
    :fullWidth="false"
    :hasWhiteBackground="hasWhiteBackground"
    :onClick="handleClick"
    icon="pi pi-clipboard"
    customClass="copy-icon"
    ariaLabel="Copy on dark background"
  />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
/*noinspection CssUnusedSymbol*/
.copy-icon {
  position: absolute;
  top: 0;
  right: 0;
  background: var(--secondary);
  border: none;
  cursor: pointer;
  font-size: 1.2rem;
  color: var(--vt-white);
  padding: 0;
  width: 30px !important;
  height: 30px !important;
}
</style>
