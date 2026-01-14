// Provides the User Guide component. // @version 2.4.0_826_8e56d02_2026-01-14_13:30:36

<script>
// It needs to be clear to the end devs what packages are being used and why. Better docs needed.
import {getUID} from '@/composables/CI4Converters.js';

/*
Usage:

<UserGuide
   fieldID="user_guide_1"
   :display="Welcome to the guide!"
   :content="`<p>This is a user guide message with <strong>HTML</strong> content.</p>`"
 />
*/

/**
 * Provides the user guide component.
 */
export default {
  // Name of the component.
  name: 'UserGuide',



  // Setting up data points for this component.
  data() {
    // noinspection JSUnresolvedVariable
    return {
      theFieldID: ''
    };
  },
  // Registering the other components used in this component.
  components: {},

  /**
   * Set up method.
   */
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {};
  },

  props: {
    fieldID: {type: String, default: ''},
    display: {type: String, default: 'View user guide'}, // Used as summary
    content: {type: String, default: 'This is a User Guide component.'} // HTML content
  },
  /**
   * Created method.
   */
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
  },

  /**
   * Code placed in this method will be automatically executed upon the component being mounted in the DOM.
   */
  async mounted() {},

  // Methods available in this component.
  methods: {},

  /* Computed */
  computed: {}
};
</script>

<template>
  <div class="row">
    <div class="col-12">
      <details
        class="user_guide_container"
        :id="theFieldID">
        <summary v-html="display"></summary>
        <div
          class="user_guide_content"
          v-html="content"></div>
      </details>
    </div>
  </div>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
/* User Guide container styles */
.user_guide_container {
  padding: 1rem;
  background-color: var(--p-message-info-background);
  border: 1px solid var(--p-message-info-border-color);
  border-radius: 4px;
  color: var(--text-color);
}
.user_guide_container *:focus-visible {
  outline: 2px dashed var(--vt-impactOrange-9s) !important;
  outline-offset: 2px !important;
}
.user_guide_container summary {
  cursor: pointer;
  background: none;
  padding: 0.5em 0;
}
.user_guide_content {
  margin-top: 1em;
  font-size: 1rem;
}
</style>
