// Provides a input field for alpha numerical.
// * @version 1.7.1_207_4b0c951_2024-05-17_14:46:12
<script>

import {getUID} from "@/composables/CI4Converters.js";
import SelectButton from "primevue/selectbutton";

/*
Usage:

-- On dark background
<SASelectButton v-model="this.yesNo"
                :disabled="this.pageLoading"
                :hasError="this.v$.yesNo.$error"
                :options="options"
                dataKey="id"
                optionLabel="label"
                optionValue="value"
                label="Yes or No"
                @update:isError="this.v$.yesNo.$reset()"/>

-- On white background
<SASelectButton v-model="this.yesNo"
                :disabled="this.pageLoading"
                :hasError="this.v$.yesNo.$error"
                :options="options"
                dataKey="id"
                optionLabel="label"
                optionValue="value"
                label="Yes or No"
                :onWhiteBackground="true"
                @update:isError="this.v$.yesNo.$reset()"/>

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
    options: {type: Array, required: true},
    optionLabel: {types: [String, Function], default: 'label'},
    optionValue: {types: [String, Function], default: 'value'},
    optionDisabled: {types: [String, Function], default: null},
    multiple: Boolean,
    disabled: Boolean,
    dataKey: {type: String, default: 'id'},
    allowEmpty: Boolean,
    pt: {types: [null | Object], default: null},
    ptOptions: {types: [null | Object], default: null},

    hasError: Boolean,
    errorMessage: String,
    fieldID: String,
    label: String,
    // Defines if the float label will turn dark when the element has focus.
    onWhiteBackground: Boolean,
    // Determines if the control will take the full width of the container.
    maxWidth: {type: Boolean, default: true},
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
                :options="options"
                :optionLabel="optionLabel"
                :optionValue="optionValue"
                :optionDisabled="optionDisabled"
                :multiple="multiple"
                :disabled="disabled"
                :dataKey="dataKey"
                :allowEmpty="allowEmpty"
                :pt="pt"
                :ptOptions="ptOptions"
                :class="{'p-invalid': isError, 'max_width': maxWidth}"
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
