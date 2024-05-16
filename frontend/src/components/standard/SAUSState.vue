// Provides the component for selecting a US State.
// * @version 1.7.1_206_f7d385a_2024-05-16_15:45:58

<script>

// noinspection JSUnusedGlobalSymbols
import {USStates} from "@/composables/CommonOptions";
import {getUID} from "@/composables/CI4Converters";
import SADropdown from "@/components/SADropdown.vue";

export default {
  // Name of the component.
  name: 'SAUSState',

  /* Setup */
  setup() {},

  /* Created */
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    if (this.label !== undefined) this.theLabel = this.label;
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    this.isError = this.hasError;
  },

  /* Mounted */
  mounted() {},

  /* Data */
  data() {
    return {
      USStates,
      theFieldID: '',
      theLabel: 'Select an option',
      theValue: null,
      isError: false,
      theErrorMessage: "Please select an option.",
    };
  },

  /* Props */
  props: {
    modelValue: null,
    fieldID: String,
    label: String,
    hasError: Boolean,
    errorMessage: String,
    disabled: Boolean,
    // Defines if the float label will turn dark when the element has focus.
    onWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: {
      type: Boolean,
      default: true
    }
  },

  /* Emits */
  emits: [
    'update:isError',
    'update:modelValue',
  ],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SADropdown
  },

  /* Methods */
  methods: {},

  /* Watch */
  watch: {
    /**
     * Watches for changes in the `hasError` prop.
     * @param newValue
     */
    hasError(newValue) {
      this.isError = newValue;
    },
  }
}
</script>

<template>
  <SADropdown v-model="this.theValue"
              :selectOptions="this.USStates"
              selectOptionLabel="label"
              selectOptionValue="id"
              selectOptionKey="id"
              :label="theLabel"
              :hasError="this.isError"
              :disabled="this.disabled"
              @update:modelValue="this.$emit('update:modelValue', $event)" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>