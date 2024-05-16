// Provides a input field for yes no select
// * @version 1.7.1_206_f7d385a_2024-05-16_15:45:58
<script>

import {getUID} from "@/composables/CI4Converters.js";
import SASelectButton from "@/components/SASelectButton.vue";

/*
Usage:

-- On dark background
<SAYesNoSelect v-model="this.newEmployee.preferred_name"
              :disabled="this.pageLoading"
              :hasError="this.v$.newEmployee.preferred_name.$error"
              label="Preferred name"
              @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAYesNoSelect v-model="this.newEmployee.preferred_name"
              :disabled="this.pageLoading"
              :hasError="this.v$.newEmployee.preferred_name.$error"
              :onWhiteBackground="true"
              label="Preferred name"
              @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAYesNoSelect',

  /** Setup **/
  setup() {
  },

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    if (this.label !== undefined) this.theLabel = this.label;
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    this.isError = this.hasError;
  },

  /** Mounted **/
  mounted() {
  },

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Select an option',
      theValue: '',
      isError: false,
      theErrorMessage: "Please select an option.",
    }
  },

  /* Props */
  props: {
    modelValue: null,
    selectOptions: {
      type: Array,
      default() {
        return [
          {id: 1, label: 'Yes', value: '1'},
          {id: 2, label: 'No', value: '0'},
        ]
      }
    },
    selectOptionLabel: {
      type: [String, Function],
      default: 'label',
    },
    selectOptionValue: {
      type: [String, Function],
      default: 'value',
    },
    selectOptionKey: {
      type: String,
      default: 'id'
    },
    hasError: Boolean,
    errorMessage: String,
    disabled: Boolean,
    fieldID: String,
    label: String,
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
    SASelectButton,
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {
    /**
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    'hasError': function (newVal) {
      this.isError = newVal;
    },
  }
}
</script>

<template>
  <SASelectButton :id="theFieldID"
                  v-model="theValue"
                  :maxWidth="maxWidth"
                  :hasError="isError"
                  :dataKey="selectOptionKey"
                  :disabled="disabled"
                  :selectOptions="selectOptions"
                  :optionLabel="selectOptionLabel"
                  :optionValue="selectOptionValue"
                  :options="selectOptions"
                  @focus="this.isError = false; this.$emit('update:isError')"
                  @update:modelValue="this.$emit('update:modelValue', $event)"/>
</template>

<style scoped>
.max_width {
  width: 100%;
}
</style>
