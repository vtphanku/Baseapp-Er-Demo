// Provides a input field for alpha numerical.
// * @version 1.7.1_206_f7d385a_2024-05-16_15:45:58
<script>

import {getUID} from "@/composables/CI4Converters.js";
import SelectButton from "primevue/selectbutton";

/*
Usage:

-- On dark background
<SASelectButton v-model="this.newEmployee.preferred_name"
                                  :disabled="this.pageLoading"
                                  :hasError="this.v$.newEmployee.preferred_name.$error"
                                  :selectOptions="options"
                                  selectOptionKey="id"
                                  selectOptionLabel="label"
                                  selectOptionValue="value"
                                  label="Preferred name"
                                  @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SASelectButton v-model="this.newEmployee.preferred_name"
                                  :disabled="this.pageLoading"
                                  :hasError="this.v$.newEmployee.preferred_name.$error"
                                  :selectOptions="options"
                                  selectOptionKey="id"
                                  selectOptionLabel="label"
                                  selectOptionValue="value"
                                  :onWhiteBackground="true"
                                  label="Preferred name"
                                  @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SASelectButton',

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
    selectOptions: {type: Array, required: true},
    selectOptionLabel: {type: [String, Function], default: 'label'},
    selectOptionValue: {type: [String, Function], default: 'value'},
    selectOptionKey: {type: String, default: 'id'},
    hasError: Boolean,
    errorMessage: String,
    disabled: Boolean,
    fieldID: String,
    label: String,
    // Defines if the float label will turn dark when the element has focus.
    onWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: {type: Boolean, default: true},
    pt: {type: Object, default: null},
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
    SelectButton,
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
  <label :for="theFieldID" :class="{'label_white_background': onWhiteBackground}">{{ theLabel }}</label>
  <SelectButton :id="theFieldID"
                v-model="theValue"
                :class="{'p-invalid': isError, 'max_width': maxWidth}"
                :disabled="disabled"
                :options="selectOptions"
                :dataKey="selectOptionKey"
                :optionLabel="selectOptionLabel"
                :optionValue="selectOptionValue"
                @focus="this.isError = false; this.$emit('update:isError')"
                @update:modelValue="this.$emit('update:modelValue', $event)"
  />
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
.max_width {
  width: 100%;
}

.label_white_background {
  color: #000;
  font-size: 12px;
}
</style>
