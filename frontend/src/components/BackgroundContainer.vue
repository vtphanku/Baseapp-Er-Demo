// Provides the Background container component. // @version 2.3.1_688_b7f2c88_2025-10-14_10:05:45

<script>
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue';

export default {
  // Name of the component.
  name: 'BackgroundContainer',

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
     * The hasWhiteBackground prop is used to determine
     * if the button is being displayed on a white background.
     */
    hasWhiteBackground: {type: Boolean, default: false},
    innerContainerClasses: {type: String, default: 'col-12 col-md-6 col-lg-3'}
  },

  /* Emits */
  emits: ['click'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    CopyToClipBoardIconButton
  },

  /* Methods */
  methods: {
    /**
     * This method is called when the button is clicked.
     * It emits a 'click' event to the parent component.
     */
    handleClick(event) {
      this.$emit('click', event);
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <div class="row mt-4">
    <div :class="`col-12 p-4 position-relative ${hasWhiteBackground ? 'white-background' : 'dark-background'}`">
      <div class="row mt-4 mb-4">
        <div :class="innerContainerClasses">
          <slot></slot>
        </div>
      </div>
      <CopyToClipBoardIconButton
        :fieldID="`copy-to-clipboard-${hasWhiteBackground ? 'white' : 'dark'}-button`"
        :hasWhiteBackground="hasWhiteBackground"
        @click="handleClick" />
    </div>
  </div>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
/*noinspection CssUnusedSymbol*/
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
}

/*noinspection CssUnusedSymbol*/
.dark-background {
  background-color: var(--card-bg);
}
</style>
