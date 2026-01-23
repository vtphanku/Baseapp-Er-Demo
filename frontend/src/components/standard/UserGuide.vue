// Provides the User Guide component. // @version 2.4.0_838_4ffcf90_2026-01-23_13:36:41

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
  <div class="row mt-2">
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
  padding: 0;
  background-color: var(--p-message-info-background);
  border: 1px solid var(--p-message-info-border-color);
  border-radius: 4px;
  color: var(--text-color);
  font-family: 'Acherus', sans-serif;
  font-size: 1.05em;
  font-weight: 400;
  line-height: 1.8;
}
.user_guide_container *:focus-visible {
  outline: 2px dashed var(--vt-impactOrange-9s) !important;
  outline-offset: 2px !important;
}
.user_guide_container summary {
  cursor: pointer;
  background: none;
  /* Added horizontal padding so the clickable area reaches the edges */
  padding: 0.5em 1em;
  /* Ensures the summary behaves as a block to fill the width */
  display: list-item;
  font-size: 1.05em;
}
/* Optional: Removes the default arrow if you want a clean bar look */
.user_guide_container summary::-webkit-details-marker {
  display: none;
}
.user_guide_container summary em {
  font-style: normal;
  font-weight: 500;
}

.user_guide_container summary strong {
  font-weight: 600;
}

.user_guide_content {
  /* Adjusted margin to align with the new summary padding */
  margin: 0 1em 1em 1em;
}

.user_guide_content :deep(*) {
  font-family: inherit;
  font-size: 1.05em;
  font-weight: 400;
  line-height: 1.5;
}

.user_guide_content :deep(strong),
.user_guide_content :deep(b) {
  font-weight: 600;
}
</style>
