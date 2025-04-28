// Provides a Message component. // * @version 2.0.0_312_785b738_2025-04-28_17:47:58
<script>
import { getUID } from '@/composables/CI4Converters.js'
import Message from 'primevue/message'

/*
Usage:

-- On dark background
<SAMessage v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAMessage v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAMessage',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
    }
  },

  /* Props */
  props: {
    /**
     * The props below are used for id and message only.
     */
    fieldID: { type: String, default: '' },
    message: { type: String, default: 'This is a message component.' },
    /**
     * The following props come directly from the DatePicker component in PrimeVue.
     */
    severity: {
      type: String,
      default: 'info',
      validator: (value) =>
        ['error', 'secondary', 'info', 'success', 'warn', 'contrast'].includes(value)
    }, // Severity level of the message
    closable: { type: Boolean, default: false }, // Whether the message can be closed manually
    sticky: { type: Boolean, default: true }, // Whether the message is sticky
    life: { type: Number, default: null }, // Auto-close delay in milliseconds
    icon: { type: String, default: null }, // Custom icon for the message
    closeIcon: { type: String, default: null }, // Icon for the close button
    closeButtonProps: { type: Object, default: null }, // Props for the close button
    dt: { type: [String, Object], default: null }, // Scoped CSS variables
    pt: { type: Object, default: null }, // Pass-through options for DOM elements
    ptOptions: { type: Object, default: null }, // Configuration for pass-through options
    unstyled: { type: Boolean, default: false }, // Remove component-related styles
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
  },

  /** Watch **/
  watch: {
  }
}
</script>

<template>
  <Message
    :id="theFieldID"
    :severity="severity"
    :closable="closable"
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
  >
    {{ message }}
  </Message>
</template>

<style scoped>
</style>
