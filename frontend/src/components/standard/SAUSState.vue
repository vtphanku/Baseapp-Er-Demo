// Provides the component for selecting a US State.
// * @version 1.7.1_214_b94d19e_2024-06-06_13:03:39

<script>

// noinspection JSUnusedGlobalSymbols
import {USStates} from "@/composables/CommonOptions";
import {getUID} from "@/composables/CI4Converters";
import SADropdown from "@/components/SADropdown.vue";

/*
Usage:

-- On dark background
<SAUSState v-model="this.state"
            label="State"
            :hasError="this.v$.state.$error"
            :disabled="this.pageLoading"
            @update:isError="this.v$.state.$reset()"/>

-- On white background
<SAUSState v-model="this.state"
            label="State"
            :hasError="this.v$.state.$error"
            :disabled="this.pageLoading"
            :onWhiteBackground="true"
            @update:isError="this.v$.state.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAUSState',

  /* Setup */
  setup() {
  },

  /* Created */
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    if (this.label !== undefined) this.theLabel = this.label;
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    this.isError = this.hasError;
  },

  /* Mounted */
  mounted() {
  },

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
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    // Defines if the float label will turn dark when the element has focus.
    onWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: {type: Boolean, default: true}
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
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue;
    },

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
              :disabled="this.disabled"
              :hasError="this.isError"
              :invalid="isError"
              :label="theLabel"
              :options="this.USStates"
              :pt="pt"
              :ptOptions="ptOptions"
              dataKey="id"
              optionLabel="label"
              optionValue="id"
              @update:modelValue="this.$emit('update:modelValue', $event)"/>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>