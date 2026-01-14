// Provides a Message component. // * @version 2.4.0_827_1e011f4_2026-01-14_13:30:59
<script>
import {getUID} from '@/composables/CI4Converters.js';
import Message from 'primevue/message';

/*
Usage:

<SAMessage
	 fieldID="message"
	 message="Lorem ipsum dolor sit amet, consectetur adipiscing elit."
	 :hasHTML="false"
	 severity="info"
	 :sticky="false"
	 :life="3000"
	 :closable="true"
	 icon="pi pi-info-circle"
 />
*/

export default {
  // Name of the component.
  name: 'SAMessage',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: ''
    };
  },

  /* Props */
  props: {
    /**
     * The props below are used for id and message only.
     */
    fieldID: {type: String, default: ''},
    message: {type: String, default: 'This is a message component.'},
    class: {type: String, default: ''}, // Custom class for the component
    hasHTML: {type: Boolean, default: false}, // Whether the message can contain HTML
    /**
     * The following props come directly from the DatePicker component in PrimeVue.
     */
    severity: {
      type: String,
      default: 'info',
      validator: (value) => ['error', 'secondary', 'info', 'success', 'warn', 'contrast'].includes(value)
    }, // Severity level of the message
    closable: {type: Boolean, default: false}, // Whether the message can be closed manually
    sticky: {type: Boolean, default: true}, // Whether the message is sticky
    life: {type: Number, default: null}, // Auto-close delay in milliseconds
    icon: {type: String, default: null}, // Custom icon for the message
    close: {type: Function, default: null}, // Function to call when the message is closed
    closeIcon: {type: String, default: null}, // Icon for the close button
    closeButtonProps: {type: Object, default: null}, // Props for the close button
    dt: {type: [String, Object], default: null}, // Scoped CSS variables
    pt: {type: Object, default: null}, // Pass-through options for DOM elements
    ptOptions: {type: Object, default: null}, // Configuration for pass-through options
    unstyled: {type: Boolean, default: false}, // Remove component-related styles
    size: {
      type: String,
      default: null,
      validator: (value) => ['small', 'large'].includes(value)
    }, // Size of the component
    variant: {
      type: String,
      default: undefined,
      validator: (value) => ['outlined', 'simple'].includes(value)
    } // Variant of the component
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Message
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (this.class !== '') {
        classes += ` ${this.class}`;
      }
      return classes;
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <Message
    :id="theFieldID"
    :severity="severity"
    :closable="closable"
    :class="this.getClasses()"
    :sticky="sticky"
    :life="life"
    :icon="icon"
    :closeIcon="closeIcon"
    :closeButtonProps="closeButtonProps"
    :dt="dt"
    :pt="pt"
    :ptOptions="ptOptions"
    :unstyled="unstyled"
    :size="size"
    :variant="variant"
    @close="close">
    <slot>
      <span
        v-if="hasHTML"
        v-html="message"></span>
      <span v-else>{{ message }}</span>
    </slot>
  </Message>
</template>

<style scoped></style>
