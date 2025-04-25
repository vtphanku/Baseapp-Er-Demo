// Provides a input field for alpha numerical. // * @version 2.0.0_307_9b5665b_2025-04-25_15:51:28
<script>
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
import PVTextarea from 'primevue/textarea'

/*
Usage:

-- On dark background
<SATextarea v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SATextarea v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SATextarea',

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
      theErrorMessage: ''
    }
  },

  /* Props */
  props: {
    ariaLabel: { type: [String, null], default: null },
    ariaLabelledby: { type: [String, null], default: null },
    autoResize: { type: Boolean, default: false },
    cols: { type: Number, default: 30 },
    disabled: Boolean,
    errorMessage: { type: String, default: 'Something went wrong' },
    fieldID: String,
    fluid: { type: [Boolean, null], default: null },
    hasError: { type: Boolean, default: false },
    hasWhiteBackground: Boolean,
    label: String,
    modelValue: { type: [null, String], default: null },
    name: { type: [null, String], default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    rows: { type: Number, default: 5 },
    size: { type: null, default: null },
    valueChange: { type: Function, default: () => {} },
    variant: { type: String, default: null }
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FloatLabel,
    PVTextarea
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ' outline-color'
      } else {
        classes += ' outline-color-for-dark'
      }
      if (this.hasError) classes += ' p-invalid'
      return classes
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = ''
      if (this.hasWhiteBackground) {
        classes += ' floatlabel_white_background'
      } else {
        classes += ' floatlabel_dark_background'
      }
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
  <FloatLabel :class="this.getFloatLabelClasses()">
    <PVTextarea
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :auto-resize="autoResize"
      :class="this.getClasses()"
      :cols="cols"
      :disabled="disabled"
      :fluid="fluid"
      :id="theFieldID"
      :invalid="isError"
      :name="name"
      :pt="pt"
      :ptOptions="ptOptions"
      :rows="rows"
      :size="size"
      :variant="variant"
      @focus="this.resetError()"
      @update:model-value="this.$emit('update:model-value', $event)"
      @value-change="console.log('value-change')"
      v-model="theValue"
    />
    <label :for="theFieldID">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
.floatlabel_white_background.p-floatlabel textarea ~ label {
  color: #fff;
}

.floatlabel_white_background.p-floatlabel textarea.p-filled ~ label,
.floatlabel_white_background.p-floatlabel textarea:focus ~ label {
  color: #000;
}

.floatlabel_dark_background.p-floatlabel textarea ~ label,
.floatlabel_dark_background.p-floatlabel textarea.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel textarea:focus ~ label {
  color: #fff !important;
}
/*noinspection CssUnusedSymbol*/
.outline-color:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-white);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid,
.outline-color-for-dark.p-invalid {
  outline: 3px dotted red;
  outline-offset: 3px;
  margin-bottom: 0.8rem;
}
</style>
