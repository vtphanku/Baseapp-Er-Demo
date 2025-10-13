// Provides an AutoComplete component with dropdowns support. // * @version 2.3.1_687_97b8c7a_2025-10-13_16:07:25
<script>
import {getUID} from '@/composables/CI4Converters.js';
import FloatLabel from 'primevue/floatlabel';
import AutoComplete from 'primevue/autocomplete';
import SAHelpText from '@/components/standard/SAHelpText.vue';

/**
 * Provides an AutoComplete component with dropdowns support.
 * @version 2.3.1_687_97b8c7a_2025-10-13_16:07:25
 * @copyright Virginia Tech, All Rights Reserved.
 **/
export default {
  // Name of the component.
  name: 'SAAutoComplete',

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
      theLabel: 'Text Label',
      theValue: '',
      isError: false,
      theErrorMessage: 'required',
      ptOptions: {
        dropdown: {
          style: 'height: 3rem; background-color: ' +
            'var(--vt-impactOrange); ' +
            'border: none; border-radius: 0 0.25rem 0.25rem 0; ' +
            'box-shadow: none;' +
            'color: var(--vt-white);',
        },
      }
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
    dropdown: {type: Boolean, default: false},
    dropdownMode: {type: String, default: 'blank'}, // 'blank' | 'current',
    modelValue: {type: [null, String], default: null},
    multipleSelection: {type: Boolean, default: false},// specifies if multiple values can be selected.
    showClear: {type: Boolean, default: false}, // whether to display the clear icon to clear the value.
    placeholder: {type: String, default: null},
    loading: {type: Boolean, default: false},
    size: {type: Number, default: null}, // Size of the input field. Accepts "small", and "large".
    invalid: {type: Boolean, default: false},
    disabled: {type: Boolean, default: false},
    // an array of suggestions to display.
    suggestions: {type: Array, default: null},
    // eslint-disable-next-line vue/require-prop-type-constructor
    optionLabel: {type: [String | Function], default: null},
    // eslint-disable-next-line vue/require-prop-type-constructor
    optionDisabled: {type: [String | Function], default: null},
    // eslint-disable-next-line vue/require-prop-type-constructor
    optionGroupLabel: {type: [String | Function], default: null},
    // eslint-disable-next-line vue/require-prop-type-constructor
    optionGroupChildren: {type: [String | Function], default: null},
    typeahead: {type: Boolean, default: true},
    scrollHeight: {type: String, default: '14rem'},
    variant: {type: String, default: ''}, // 'outlined' | 'filled'
    dataKey: {type: String, default: null}, // A property to uniquely identify an option.
    minLength: {type: Number, default: 1},
    delay: {type: Number, default: 300},
    appendTo: {type: [HTMLElement, String], default: 'body'}, // 'body' | 'self'
    forceSelection: {type: Boolean, default: false},
    completeOnSelect: {type: Boolean, default: false},
    inputId: {type: String, default: null},
    inputClass: {type: [String, Object], default: null},
    inputStyle: {type: [Object], default: null},
    panelClass: {type: [String, Object], default: null},
    panelStyle: {type: Object, default: null},
    overlayClass: {type: [String, Object], default: null},
    overlayStyle: {type: Object, default: null},
    dropdownClass: {type: [String, Object], default: null},
    dropdownIcon: {type: String, default: null},
    ariaLabel: {type: String, default: null},
    ariaLabelledby: {type: String, default: null}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate', 'clear', 'change', 'complete'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAHelpText,
    FloatLabel,
    AutoComplete,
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
        classes += ' outline-color-for-dark';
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
    <FloatLabel :class="this.getFloatLabelClasses">
      <AutoComplete
        :id="theFieldID"
        :class="getClasses()"
        v-model="theValue"
        :dropdown="dropdown"
        :dropdown-mode="dropdownMode"
        :multiple="multipleSelection"
        :show-clear="showClear"
        :placeholder="placeholder"
        :loading="loading"
        :size="size"
        :invalid="invalid || isError"
        :disabled="disabled"
        :suggestions="suggestions"
        :option-label="optionLabel"
        :option-disabled="optionDisabled"
        :option-group-label="optionGroupLabel"
        :option-group-children="optionGroupChildren"
        :typeahead="typeahead"
        :scroll-height="scrollHeight"
        :variant="variant"
        :data-key="dataKey"
        :min-length="minLength"
        :delay="delay"
        :append-to="appendTo"
        :force-selection="forceSelection"
        :complete-on-select="completeOnSelect"
        :input-id="theFieldID"
        :input-class="inputClass"
        :input-style="inputStyle"
        :panel-class="panelClass"
        :panel-style="panelStyle"
        :overlay-class="overlayClass"
        :overlay-style="overlayStyle"
        :dropdown-class="dropdownClass"
        :dropdown-icon="dropdownIcon"
        :aria-label="ariaLabel"
        :aria-labelledby="ariaLabelledby"
        :pt="this.ptOptions"
        @clear="$emit('clear', $event)"
        @change="$emit('change', $event)"
        @complete="$emit('complete', $event)"
        @focus="resetError"
        @blur="$emit('update:validate', $event)"
        @input="$emit('update:model-value', $event)" />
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
    <AutoComplete
      :id="theFieldID"
      :class="getClasses()"
      v-model="theValue"
      :dropdown="dropdown"
      :dropdown-mode="dropdownMode"
      :multiple="multipleSelection"
      :show-clear="showClear"
      :placeholder="placeholder"
      :loading="loading"
      :size="size"
      :invalid="invalid || isError"
      :disabled="disabled"
      :suggestions="suggestions"
      :option-label="optionLabel"
      :option-disabled="optionDisabled"
      :option-group-label="optionGroupLabel"
      :option-group-children="optionGroupChildren"
      :typeahead="typeahead"
      :scroll-height="scrollHeight"
      :variant="variant"
      :data-key="dataKey"
      :min-length="minLength"
      :delay="delay"
      :append-to="appendTo"
      :force-selection="forceSelection"
      :complete-on-select="completeOnSelect"
      :input-id="theFieldID"
      :input-class="inputClass"
      :input-style="inputStyle"
      :panel-class="panelClass"
      :panel-style="panelStyle"
      :overlay-class="overlayClass"
      :overlay-style="overlayStyle"
      :dropdown-class="dropdownClass"
      :dropdown-icon="dropdownIcon"
      :aria-label="ariaLabel"
      :aria-labelledby="ariaLabelledby"
      @clear="$emit('clear', $event)"
      @change="$emit('change', $event)"
      @complete="$emit('complete', $event)"
      @focus="resetError"
      @blur="$emit('update:validate', $event)"
      @input="$emit('update:model-value', $event)" />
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

.floatlabel_white_background.p-floatlabel .p-autocomplete.p-inputwrapper ~ label {
  color: #fff;
  top: 1.9em;
}

.floatlabel_white_background.p-floatlabel .p-autocomplete.p-inputwrapper-filled ~ label,
.floatlabel_white_background.p-floatlabel .p-autocomplete:has(:focus) ~ label {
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
.floatlabel_white_background .p-chip {
  background-color: var(--vt-impactOrange);
  color: var(#fff);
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
.dark-background .p-inputtext:not(.p-invalid):not(.p-disabled) {
  outline-color: #fff;
}

/*noinspection CssUnusedSymbol*/
.not-floating-label {
  color: #000;
}
.outline-color, .outline-color-for-dark {
  display: flex;
  flex-wrap: nowrap;
  align-items: center;
}
/*noinspection CssUnusedSymbol*/
.outline-color input:not(.p-invalid):not(.p-disabled):focus-within {
  outline: 1px solid var(--vt-impactOrange-9s);
  outline-offset: 0;
}
/*noinspection CssUnusedSymbol*/
.outline-color-for-dark input:not(.p-invalid):not(.p-disabled):focus-within {
  outline: 2px dashed var(--vt-white)!important;
  outline-offset: 0;
}
/*noinspection CssUnusedSymbol*/
.not-floating-label-dark {
  color: var(--vt-white);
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
