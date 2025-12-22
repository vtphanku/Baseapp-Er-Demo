// Provides the User Guide component. // @version 2.4.0_819_1331970_2025-12-22_10:15:38

<script>
// It needs to be clear to the end devs what packages are being used and why. Better docs needed.
import SAMessage from '@/components/standard/SAMessage.vue';
import {getUID} from '@/composables/CI4Converters.js';

/**
 * Provides the user guide component.
 */
export default {
  // Name of the component.
  name: 'UserGuide',

  props: {
    fieldID: {type: String, default: ''},
    messageHTMLOrSting: {type: String, default: 'This is a User Guide component.'},
    hasHTML: {type: Boolean, default: true}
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
  <SAMessage
    :fieldID="theFieldID"
    :message="messageHTMLOrSting"
    severity="info"
    :hasHTML="hasHTML"
    :pt="ptOptions"
    icon="pi pi-info-circle" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
