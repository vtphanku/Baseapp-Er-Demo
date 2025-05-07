// Provides a input field for alpha numerical. // * @version 2.0.0_350_58b0105_2025-05-07_17:33:53
<script>
import { getUID } from '@/composables/CI4Converters.js'
import SelectButton from 'primevue/selectbutton'

/*
Usage:

-- On dark background
<SASelectButton v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SASelectButton v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SASelectButton',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
    if (this.label !== undefined) this.theLabel = this.label
    if (this.errorMessage) this.theErrorMessage = this.errorMessage
    if (this.modelValue) this.theValue = this.modelValue
    this.isError = this.hasError
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Text Label',
      theValue: '',
      isError: false,
      theErrorMessage: 'required'
    }
  },

  /* Props */
  props: {
    modelValue: { type: [null, String], default: null },
    name: String,
    options: { type: Array, required: true },
    optionLabel: { type: [String, Function], default: 'label' },
    optionValue: { type: [String, Function], default: 'value' },
    optionDisabled: { type: [String, Function], default: null },
    maxWidth: { type: Boolean, default: false },
    multiple: { type: Boolean, default: false },
    disabled: Boolean,
    dataKey: { type: [null, String], default: null },
    allowEmpty: { type: Boolean, default: false },
    ariaLabelledby: { type: [null, String], default: null },
    size: { type: null, default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    //
    hasError: Boolean,
    errorMessage: { type: String, default: 'Something went wrong' },
    fieldID: String,
    label: String,
    // Defines if the float label will turn dark when the element has focus.
    hasWhiteBackground: Boolean,
    loading: Boolean
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SelectButton
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getLabelClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ' label_white_background'
      } else {
        classes += ' label_dark_background'
      }
      return classes
    },
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = ''
      if (this.maxWidth) classes += ' max_width'
      if (!this.hasWhiteBackground) {
        classes += ' dark'
      }
      if (this.hasError) classes += ' p-invalid'
      return classes
    },
    /**
     * Resets the error state.
     */
    resetError() {
      this.isError = false
      this.$emit('update:is-error')
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue
    },

    /**
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    hasError(newVal) {
      this.isError = newVal
      this.theErrorMessage = this.$props.errorMessage
    }
  }
}
</script>

<template>
  <label :for="theFieldID" :class="this.getLabelClasses()">{{ theLabel }}</label>
  <SelectButton
    :id="theFieldID"
    v-model="theValue"
    :allow-empty="allowEmpty"
    :aria-labelledby="ariaLabelledby"
    :class="this.getClasses()"
    :data-key="dataKey"
    :disabled="loading || disabled"
    :invalid="isError"
    :multiple="multiple"
    :name="name"
    :optionDisabled="optionDisabled"
    :optionLabel="optionLabel"
    :optionValue="optionValue"
    :options="options"
    :pt="pt"
    :ptOptions="ptOptions"
    :size="size"
    @update:model-value="this.$emit('update:model-value', $event)"
    @blur="this.$emit('update:model-value', $event.target.value)"
    @focus="this.resetError()"
  />
  <small v-if="isError" class="p-error mt-2">{{ theErrorMessage }}</small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

/*noinspection CssUnusedSymbol*/
.label_white_background {
  color: #000;
}

/*noinspection CssUnusedSymbol*/
.label_dark_background {
  color: #fff;
}
</style>
