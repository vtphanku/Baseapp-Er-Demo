// Provides the component for a dropdown component
// * @version 1.7.1_205_12ed5b1_2024-05-14_15:39:11

<script>

// noinspection JSUnusedGlobalSymbols
import Dropdown from "primevue/dropdown";
import {getUID} from "@/composables/CI4Converters";
import FloatLabel from "primevue/floatlabel";

/*
Usage:

-- On dark background
<SADropdown v-model="this.newEmployee.hiring_category_id"
            :selectOptions="this.USStates"
            selectOptionLabel="label"
            selectOptionValue="id"
            selectOptionKey="id"
            label="Employee state"
            :hasError="this.v$.newEmployee.hiring_category_id.$error"
            :disabled="this.pageLoading"
            @update:isError="this.v$.newEmployee.hiring_category_id.$reset()"/>

-- On white background
<SADropdown v-model="this.newEmployee.hiring_category_id"
            :selectOptions="this.USStates"
            selectOptionLabel="label"
            selectOptionValue="id"
            selectOptionKey="id"
            label="Employee state"
            :hasError="this.v$.newEmployee.hiring_category_id.$error"
            :disabled="this.pageLoading"
            :onWhiteBackground="true"
            @update:isError="this.v$.newEmployee.hiring_category_id.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SADropdown',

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
  mounted() {},

  /* Data */
  data() {
    return {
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
    selectOptions: {
      type: Array,
      required: true,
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
    Dropdown,
    FloatLabel,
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
  <FloatLabel :class="{'float_label_white_background': onWhiteBackground}">
    <Dropdown :id="theFieldID"
              v-model="theValue"
              :class="{'p-invalid': isError, 'max_width': maxWidth}"
              :disabled="disabled"
              :options="selectOptions"
              :dataKey="selectOptionKey"
              :optionLabel="selectOptionLabel"
              :optionValue="selectOptionValue"
              @focus="this.isError = false; this.$emit('update:isError')"
              @update:modelValue="this.$emit('update:modelValue', $event)"/>
    <label :for="theFieldID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style lang="scss" scoped>
.max_width {
  width: 100%;
}

.p-dropdown {
  border: 1px solid #fff;
}
</style>

