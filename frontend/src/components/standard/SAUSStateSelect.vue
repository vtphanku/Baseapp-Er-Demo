// Provides a Select (aka Dropdown) element for selecting a US State. // * @version 2.3.1_796_ce3bb93_2025-12-04_09:43:56
2.3.0_581_58436e3_2025-08-08_15:17:01
<script>
import {getUID} from '@/composables/CI4Converters.js';
import FloatLabel from 'primevue/floatlabel';
import PVSelect from 'primevue/select';
import SAHelpText from '@/components/standard/SAHelpText.vue';
import {USStates} from '@/composables/CommonOptions.js';

/*
Usage:

-- On dark background
<SASelect v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SASelect v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAUSStateSelect',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    if (this.label !== undefined) this.theLabel = this.label;
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    this.isError = this.hasError;
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Select an option',
      theValue: '',
      isError: false,
      theErrorMessage: 'Please select an option.',
      USStates
    };
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: {type: String, default: 'An error occurred'},
    fieldID: {type: String, default: ''},
    hasError: {type: Boolean, default: false},
    hasWhiteBackground: {type: Boolean, default: false},
    label: {type: String, default: ''},
    helpText: {type: String, default: ''},
    required: {type: [Boolean, null], default: null},
    floatTheLabel: {type: Boolean, default: true},
    showLabel: {type: Boolean, default: true},
    /**
     * The following props come directly from the Select component in PrimeVue.
     */
    modelValue: {type: [null, String], default: null},
    size: {type: null, default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    disabled: Boolean,
    name: String,
    options: {type: Array, default: () => []},
    optionLabel: {type: String, default: 'label'},
    optionValue: {type: [String, Function], default: 'id'},
    placeholder: String,
    fluid: Boolean,
    labelId: String,
    labelClass: {type: [String, Object], default: null},
    labelStyle: Object,
    overlayClass: {type: [String, Object], default: null},
    overlayStyle: Object,
    loading: Boolean,
    ariaLabel: String,
    ariaLabelledby: String,
    clearIcon: {type: String, default: null},
    showClear: {type: Boolean, default: false}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAHelpText,
    FloatLabel,
    PVSelect
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (this.maxWidth) classes += ' max_width';
      if (this.hasWhiteBackground) {
        classes += ' outline-color';
      } else {
        classes += ' outline-color-for-dark border_white';
      }
      if (this.hasError) classes += ' p-invalid';
      return classes;
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getFloatLabelClasses() {
      let classes = '';
      if (this.hasWhiteBackground) {
        classes += ' floatlabel_white_background';
      } else {
        classes += ' floatlabel_dark_background';
      }
      return classes;
    },
    /**
     * Returns the classes for the non-float label.
     * @returns {string}
     */
    getNonFloatLabelClasses() {
      let classes = 'mb-0';
      if (this.hasWhiteBackground) {
        classes += ' not-floating-label';
      } else {
        classes += ' not-floating-label-dark';
      }
      return classes;
    },
    /**
     * Resets the error state.
     */
    resetError() {
      this.isError = false;
      this.$emit('update:is-error');
    },
    /**
     * Returns the classes that whether to show the label.
     * @returns {string}
     */
    getShowLabelClasses() {
      return this.showLabel ? 'show_label' : 'dont_show_label';
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue;
    },

    /**
     * Watches for the changes in the hasError prop.
     * @param newValue The new value.
     */
    hasError(newValue) {
      this.isError = newValue;
      this.theErrorMessage = this.$props.errorMessage;
    }
  }
};
</script>

<template>
  <template v-if="floatTheLabel">
    <FloatLabel :class="this.getFloatLabelClasses()">
      <PVSelect
        :id="theFieldID"
        v-model="theValue"
        :class="this.getClasses()"
        :clearIcon="clearIcon"
        :name="name"
        :options="USStates"
        :optionLabel="optionLabel"
        :optionValue="optionValue"
        :disabled="disabled"
        :placeholder="placeholder"
        :invalid="isError"
        :size="size"
        :showClear="showClear"
        :fluid="fluid"
        :labelId="labelId"
        :labelClass="labelClass"
        :labelStyle="labelStyle"
        :overlayClass="overlayClass"
        :overlayStyle="overlayStyle"
        :loading="loading"
        :aria-label="ariaLabel"
        :aria-labelledby="ariaLabelledby"
        :pt="pt"
        :ptOptions="ptOptions"
        @blur="this.$emit('update:validate', $event.target.value)"
        @focus="this.resetError()"
        @update:model-value="this.$emit('update:model-value', $event)" />
      <label
        :for="theFieldID"
        :class="getShowLabelClasses()"
        class="mb-0">
        <span
          v-if="required"
          class="required"
          >*</span
        >
        {{ ' ' + theLabel }}
      </label>
    </FloatLabel>
    <SAHelpText
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
  </template>
  <template v-else>
    <label
      :for="theFieldID"
      :class="[getNonFloatLabelClasses(), getShowLabelClasses()]">
      <span
        v-if="required"
        class="required"
        >*</span
      >
      {{ ' ' + theLabel }}
    </label>
    <PVSelect
      :id="theFieldID"
      v-model="theValue"
      :class="this.getClasses()"
      :clearIcon="clearIcon"
      :name="name"
      :options="USStates"
      :optionLabel="optionLabel"
      :optionValue="optionValue"
      :disabled="disabled"
      :placeholder="placeholder"
      :invalid="isError"
      :size="size"
      :showClear="false"
      :fluid="fluid"
      :labelId="labelId"
      :labelClass="labelClass"
      :labelStyle="labelStyle"
      :overlayClass="overlayClass"
      :overlayStyle="overlayStyle"
      :loading="loading"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      :pt="pt"
      :ptOptions="ptOptions"
      @blur="this.$emit('update:validate', $event.target.value)"
      @focus="this.resetError()"
      @update:model-value="this.$emit('update:model-value', $event)" />
    <SAHelpText
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
  </template>
  <small
    v-if="isError"
    class="p-error"
    :class="helpText !== '' ? 'mt-2' : ''">
    {{ theErrorMessage }}
  </small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

.floatlabel_white_background.p-floatlabel .p-select.p-inputwrapper ~ label {
  color: #fff;
  top: 1.9em;
}

.floatlabel_white_background.p-floatlabel .p-select.p-inputwrapper-filled ~ label,
.floatlabel_white_background.p-floatlabel .p-select:has(:focus) ~ label {
  color: #000;
  top: -1.2em;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel input ~ label,
.floatlabel_dark_background.p-floatlabel input.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel input:focus ~ label,
.floatlabel_dark_background.p-floatlabel:has(.p-inputwrapper-filled) label {
  color: #fff !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel:has(.p-select-open) label {
  color: #fff !important;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel:has(input.p-filled) label,
.floatlabel_dark_background.p-floatlabel:has(textarea.p-filled) label,
.floatlabel_dark_background.p-floatlabel:has(.p-inputwrapper-filled) label,
.floatlabel_dark_background.p-floatlabel:has(.p-inputwrapper-focus) label,
.floatlabel_dark_background.p-floatlabel:has(.p-select-open) label {
  color: var(--vt-white) !important;
}
/*noinspection CssUnusedSymbol*/
.not-floating-label {
  color: #000;
}
/*noinspection CssUnusedSymbol*/
.not-floating-label-dark {
  color: var(--vt-white);
}
/*noinspection CssUnusedSymbol*/
.border_white.p-select {
  border: 1px solid #fff;
}
/*noinspection CssUnusedSymbol*/
.outline-color {
  outline: none;
  outline-offset: 0;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark {
  outline: none;
  outline-offset: 0;
}
/*noinspection CssUnusedSymbol*/
.outline-color:not(.p-disabled):focus-within,
.p-select-open.outline-color:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
  border: none;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark:not(.p-disabled):focus-within,
.p-select-open.outline-color-for-dark:not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-white);
  outline-offset: 3px;
  border: none;
}
/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid,
.outline-color-for-dark.p-invalid {
  outline: 3px dotted red;
  outline-offset: 3px;
  margin-bottom: 0.8rem;
  border: none;
}
/*noinspection CssUnusedSymbol*/
.outline-color.p-invalid:not(> :has(.p-inputwrapper-filled)) ~ label {
  color: var(--vt-white) !important;
}
.outline-color-for-dark.p-invalid ~ label {
  color: var(--vt-white) !important;
}
/*noinspection CssUnusedSymbol*/
.show_label {
  display: inline-block;
}
/*noinspection CssUnusedSymbol*/
.dont_show_label {
  display: none;
}
</style>
