// Provides the component for a dropdown component
// * @version 0.1.0_208_47b9b00_2024-05-17_15:33:04

<script>

// noinspection JSUnusedGlobalSymbols
import Dropdown from "primevue/dropdown";
import {getUID} from "@/composables/CI4Converters";
import FloatLabel from "primevue/floatlabel";

/*
Usage:

-- On dark background
<SADropdown v-model="this.state"
            :selectOptions="this.USStates"
            optionLabel="label"
            optionValue="id"
            dataKey="id"
            label="State"
            :hasError="this.v$.state.$error"
            :disabled="this.pageLoading"
            @update:isError="this.v$.state.$reset()"/>

-- On white background
<SADropdown v-model="this.state"
            :selectOptions="this.USStates"
            optionLabel="label"
            optionValue="id"
            dataKey="id"
            label="State"
            :hasError="this.v$.state.$error"
            :disabled="this.pageLoading"
            :onWhiteBackground="true"
            @update:isError="this.v$.state.$reset()"/>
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
  mounted() {
  },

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
    options: {type: Array, required: true},
    optionLabel: {type: [String, Function], default: 'label'},
    optionValue: {type: [String, Function], default: 'value'},
    optionDisabled: {type: [String, Function], default: null},
    optionGroupLabel: {type: [String, Function], default: null},
    optionGroupChildren: {type: [String, Function], default: null},
    scrollHeight: {type: String, default: '200px'},
    filter: Boolean,
    filterPlaceholder: {type: String, default: null},
    filterMatchMode: {type: String, default: 'contains'},
    filterFields: {type: Array, default: null},
    disabled: Boolean,
    dataKey: {type: String, default: 'id'},
    showClear: Boolean,
    resetFilterOnHide: Boolean,
    resetFilterOnClear: Boolean,
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    fieldID: String,
    label: String,
    hasError: Boolean,
    errorMessage: String,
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
    Dropdown,
    FloatLabel,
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
  <FloatLabel :class="{'float_label_white_background': onWhiteBackground}">
    <Dropdown :id="theFieldID"
              v-model="theValue"
              :options="options"
              :optionLabel="optionLabel"
              :optionValue="optionValue"
              :optionDisabled="optionDisabled"
              :optionGroupLabel="optionGroupLabel"
              :optionGroupChildren="optionGroupChildren"
              :scrollHeight="scrollHeight"
              :filter="filter"
              :filterPlaceholder="filterPlaceholder"
              :filterMatchMode="filterMatchMode"
              :filterFields="filterFields"
              :disabled="disabled"
              :dataKey="dataKey"
              :showClear="showClear"
              :resetFilterOnHide="resetFilterOnHide"
              :resetFilterOnClear="resetFilterOnClear"
              :pt="pt"
              :ptOptions="ptOptions"
              :invalid="isError"
              :class="{'p-invalid': isError, 'max_width': maxWidth}"
              @focus="this.isError = false; this.$emit('update:isError')"
              @update:modelValue="this.$emit('update:modelValue', $event)"
    />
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

