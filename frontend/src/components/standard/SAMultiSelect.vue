// Provides a dropdown with options for selecting multiple items. // * @version 2.2.2_562_913b0ea_2025-08-01_14:53:32
2.2.1_516_01680ec_2025-06-13_16:10:20 2.2.1_515_507dddd_2025-06-13_15:22:18
<script>
import { getUID } from '@/composables/CI4Converters.js'
import FloatLabel from 'primevue/floatlabel'
import MultiSelect from 'primevue/multiselect'
import SACheckbox from '@/components/standard/SACheckbox.vue'

/*
Usage:

-- On dark background
<SAMultiSelect v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAMultiSelect v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAMultiSelect',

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
      theErrorMessage: 'required',
      selectAll: false,
      pcFilterOptionsForMultiSelect: {
        pcFilterContainer: {
          root: {
            style: 'display: none;'
          }
        },
        pcHeaderCheckbox: {
          root: {
            style: 'display: none;'
          }
        }
      }
    }
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: { type: String, default: 'An error occurred' },
    fieldID: { type: String, default: '' },
    hasError: { type: Boolean, default: false },
    hasWhiteBackground: { type: Boolean, default: false },
    label: { type: String, default: '' },
    showFilter: { type: Boolean, default: false },
    /**
     * The following props come directly from the MultiSelect component in PrimeVue.
     */
    clearIcon: { type: String, default: null },
    disabled: Boolean,
    display: { type: String, default: 'comma' }, // can also use 'chip'
    name: String,
    options: { type: Array, default: () => [] },
    optionLabel: { type: String, default: 'id' },
    optionValue: { type: [String, Function, null], default: null },
    optionDisabled: { type: String, default: null },
    optionGroupLabel: { type: String, default: null },
    optionGroupChildren: { type: String, default: null },
    placeholder: String,
    fluid: Boolean,
    labelId: String,
    labelClass: { type: [String, Object], default: null },
    labelStyle: Object,
    maxSelectedLabels: { type: Number, default: 3 },
    modelValue: { type: Array, default: null },
    overlayClass: { type: [String, Object], default: null },
    overlayStyle: Object,
    loading: Boolean,
    scrollHeight: { type: String, default: '14rem' },
    showClear: { type: Boolean, default: false },
    size: { type: null, default: null },
    dt: { type: [null, Object], default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    ariaLabel: String,
    ariaLabelledby: String,
    variant: { type: String, default: null }
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SACheckbox,
    FloatLabel,
    MultiSelect
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = 'min_width'
      if (this.maxWidth) classes += ' max_width'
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
    },
    /**
     * Selects all options in the MultiSelect component.
     */
    selectAllMethod(value) {
      if (value) {
        this.theValue = this.options
      } else {
        this.theValue = []
      }
      this.$emit('update:model-value', this.theValue)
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
      // if all options are selected, set selectAll to true
      if (typeof newValue === 'object' && newValue.length > 0) {
        this.selectAll = newValue.length === this.options.length
      }
    },

    /**
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    hasError(newVal) {
      this.isError = newVal
    }
  }
}
</script>

<template>
  <FloatLabel :class="this.getFloatLabelClasses()">
    <MultiSelect
      v-model="theValue"
      :class="this.getClasses()"
      :display="display"
      :name="name"
      :options="options"
      :option-label="optionLabel"
      :option-value="optionValue"
      :option-disabled="optionDisabled"
      :option-group-label="optionGroupLabel"
      :option-group-children="optionGroupChildren"
      :disabled="disabled"
      :filter="showFilter"
      :invalid="isError"
      :size="size"
      :show-clear="false"
      :fluid="fluid"
      :input-id="theFieldID"
      :labelId="labelId"
      :labelClass="labelClass"
      :labelStyle="labelStyle"
      :max-selected-labels="maxSelectedLabels"
      :overlay-class="overlayClass"
      :overlay-style="overlayStyle"
      :loading="loading"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :placeholder="placeholder"
      :dt="dt"
      :pt="pt"
      :ptOptions="ptOptions"
      :showClear="showClear"
      clear-icon="clearIcon"
      :scroll-height="scrollHeight"
      :variant="variant"
      @blur="this.$emit('update:validate', $event.target.value)"
      @focus="this.resetError()"
      @update:model-value="this.$emit('update:model-value', $event)"
    >
      <template #header>
        <div class="row mt-4">
          <div class="col-12">
            <SACheckbox
              :modelValue="selectAll"
              :hasError="false"
              label="Select All/None"
              :hasWhiteBackground="false"
              errorMessage=""
              :binary="true"
              fieldID="selectAll"
              name="selectAll"
              label-position="right"
              @update:modelValue="selectAllMethod"
            />
          </div>
        </div>
      </template>
      <slot></slot>
    </MultiSelect>
    <label :for="theFieldID" class="mb-0">{{ theLabel }}</label>
  </FloatLabel>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.min_width {
  min-width: max(300px, 100%);
}

/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

.floatlabel_white_background.p-floatlabel .p-multiselect ~ label {
  color: #fff;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-filled ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-focus ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-filled.p-invalid ~ label,
.floatlabel_white_background.p-floatlabel .p-multiselect.p-inputwrapper-focus.p-invalid ~ label,
.floatlabel_white_background.p-floatlabel
  .p-multiselect.p-inputwrapper-filled:has(.p-invalid)
  ~ label,
.floatlabel_white_background.p-floatlabel
  .p-multiselect.p-inputwrapper-focus:has(.p-invalid)
  ~ label {
  color: #000;
  top: -1.6em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel
  .p-multiselect.p-invalid:not(.p-inputwrapper-filled)
  ~ label {
  top: 1.4em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-filled)
  ~ label,
.floatlabel_white_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-focus)
  ~ label {
  top: 0.9em !important;
  color: #fff !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel .p-multiselect ~ label {
  color: #fff !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-filled ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-focus ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-filled.p-invalid ~ label,
.floatlabel_dark_background.p-floatlabel .p-multiselect.p-inputwrapper-focus.p-invalid ~ label,
.floatlabel_dark_background.p-floatlabel
  .p-multiselect.p-inputwrapper-filled:has(.p-invalid)
  ~ label,
.floatlabel_dark_background.p-floatlabel
  .p-multiselect.p-inputwrapper-focus:has(.p-invalid)
  ~ label {
  color: #fff;
  top: -1.6em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel
  .p-multiselect.p-invalid:not(.p-inputwrapper-filled)
  ~ label {
  top: 1.4em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-filled)
  ~ label,
.floatlabel_dark_background.p-floatlabel
  .p-multiselect-open.p-invalid:not(.p-inputwrapper-focus)
  ~ label {
  top: 0.9em !important;
}

/*noinspection CssUnusedSymbol*/
.outline-color {
  outline: 1px solid var(--vt-impactOrange-9s);
  outline-offset: 0;
}

/*noinspection CssUnusedSymbol*/
.outline-color:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}

/*noinspection CssUnusedSymbol*/
.outline-color-for-dark {
  outline: 1px solid var(--vt-white);
  outline-offset: 0;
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

/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid:not(> :has(.p-inputwrapper-filled)) ~ label {
  color: var(--vt-white) !important;
}

.outline-color-for-dark.p-invalid ~ label {
  color: var(--vt-white) !important;
}
</style>
