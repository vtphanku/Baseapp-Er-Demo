// Provides the User Guide component. // @version 2.4.0_822_e2ab55b_2025-12-22_11:17:20

<script>
// It needs to be clear to the end devs what packages are being used and why. Better docs needed.
import SAMessage from '@/components/standard/SAMessage.vue';
import {getUID} from '@/composables/CI4Converters.js';

/*
Usage:

<UserGuide
   fieldID="user_guide_1"
   :messageHTMLOrSting="`<p>This is a user guide message with <strong>HTML</strong> content.</p>`"
   :hasHTML="true"
   size="large"
 />
*/

/**
 * Provides the user guide component.
 */
export default {
  // Name of the component.
  name: 'UserGuide',

  props: {
    fieldID: {type: String, default: ''},
    messageHTMLOrSting: {type: String, default: 'This is a User Guide component.'},
    hasHTML: {type: Boolean, default: true},
    size: {
      type: String,
      default: null,
      validator: (value) => ['small', 'large'].includes(value)
    } // Size of the component
  },

  // Registering the other components used in this component.
  components: {
    SAMessage
  },

  // Setting up data points for this component.
  data() {
    // noinspection JSUnresolvedVariable
    return {
      theFieldID: '',
      // The class defined below in the ptOptions is used to style the content of the user guide message
      // defined in the message-and-toast.css file.
      ptOptions: {
        content: {
          class: 'user_guide_content'
        }
      }
    };
  },

  /**
   * Set up method.
   */
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {};
  },

  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {},

  /**
   * Created method.
   */
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
  },

  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {};
  },

  // Methods available in this component.
  methods: {},

  /**
   * Code placed in this method will be automatically executed upon the component being mounted in the DOM.
   */
  async mounted() {},
  /* Computed */
  computed: {}
};
</script>

<template>
  <div class="row">
    <div class="col-12">
      <SAMessage
        :fieldID="theFieldID"
        :message="messageHTMLOrSting"
        severity="info"
        :hasHTML="hasHTML"
        :size="size"
        :pt="ptOptions"
        icon="pi pi-info-circle" />
    </div>
  </div>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
