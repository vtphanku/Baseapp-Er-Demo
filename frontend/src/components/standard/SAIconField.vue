// Provides an IconField component. // * @version 2.3.1_798_b9eb765_2025-12-04_10:12:17
<script>
import {getUID} from '@/composables/CI4Converters.js';
import FloatLabel from 'primevue/floatlabel';
import InputText from 'primevue/inputtext';
import IconField from 'primevue/iconfield';
import InputIcon from 'primevue/inputicon';
import SAHelpText from '@/components/standard/SAHelpText.vue';
/*
Usage:

-- On dark background
<SAIconField v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAIconField v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAIconField',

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
      theLabel: '',
      theValue: '',
      isError: false,
      theErrorMessage: ''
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
    floatTheLabel: {type: Boolean, default: true},
    inputType: {type: String, default: null},
    showLabel: {type: Boolean, default: true},
    customIconFieldClasses: {type: String, default: ''},
    customInputIconClasses: {type: String, default: ''},
    /**
     * The following props come directly from the InputText component in PrimeVue.
     */
    autofocus: {type: Boolean, default: null},
    disabled: {type: Boolean, default: false},
    fluid: {type: [Boolean, null], default: null},
    inputmode: {type: String, default: null},
    max: {type: [Number, null], default: null},
    maxlength: {type: [Number, null], default: null},
    min: {type: [Number, null], default: null},
    minlength: {type: [Number, null], default: null},
    modelValue: {type: [null, String], default: null},
    pattern: {type: [String, null], default: null},
    placeholder: {type: String, default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    readonly: {type: Boolean, default: false},
    required: {type: [Boolean, null], default: null},
    size: {type: null, default: 'base'}, // can be 'small', 'base', 'large'
    step: {type: [Number, null], default: 1},
    unstyled: {type: Boolean, default: false},
    variant: {type: String, default: 'filled'},
    /**
     * The following props are passed to the IconField component
     */
    // Provides props for IconField component
    iconFieldPt: {type: [null, Object], default: null},
    iconFieldPtOptions: {type: [null, Object], default: null},
    iconFieldUnstyled: {type: Boolean, default: false},
    /**
     * The following props are for the InputIcon component
     */
    icon: {type: [String, null], default: 'pi pi-search'},
    inputIconPt: {type: [null, Object], default: null},
    inputIconPtOptions: {type: [null, Object], default: null},
    inputIconUnstyled: {type: Boolean, default: false}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    FloatLabel,
    InputText,
    IconField,
    InputIcon,
    SAHelpText
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the InputText.
     * @returns {string}
     */
    getInputTextClasses() {
      let classes = 'extra_padding_left';
      if (this.fluid) classes += ' max_width';
      if (this.hasWhiteBackground) {
        classes += ' outline-color';
      } else {
        classes += ' outline-color-for-dark';
      }
      if (this.customIconFieldClasses !== '') {
        classes += ` ${this.customIconFieldClasses}`;
      }
      if (this.hasError) classes += ' p-invalid';
      return classes;
    },
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getIconClasses() {
      let classes = '';
      classes += ` ${this.icon}`;
      if (this.customInputIconClasses !== '') {
        classes += ` ${this.customInputIconClasses}`;
      }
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
  },
  /** Computed Properties **/
  computed: {
    computedInputIconPt() {
      return {
        root: {
          class: 'pb-4',
          style: {
            color: this.floatTheLabel ? '#fff' : 'var(--p-iconfield-icon-color)'
          }
        }
      };
    }
  }
};
</script>

<template>
  <template v-if="floatTheLabel">
    <FloatLabel :class="this.getFloatLabelClasses()">
      <IconField
        :pt="iconFieldPt"
        :ptOptions="iconFieldPtOptions"
        :unstyled="iconFieldUnstyled">
        <InputIcon
          :class="this.getIconClasses()"
          :pt="computedInputIconPt"
          :ptOptions="inputIconPtOptions"
          :unstyled="inputIconUnstyled" />
        <InputText
          :id="theFieldID"
          v-model="theValue"
          :class="this.getInputTextClasses()"
          :autofocus="autofocus"
          :disabled="disabled"
          :fluid="fluid"
          :inputmode="inputmode"
          :invalid="isError"
          :max="max"
          :maxlength="maxlength"
          :min="min"
          :minlength="minlength"
          :pattern="pattern"
          :placeholder="placeholder"
          :pt="pt"
          :ptOptions="ptOptions"
          :readonly="readonly"
          :required="required"
          :size="size"
          :step="step"
          :type="inputType"
          :unstyled="unstyled"
          :variant="variant"
          @blur="this.$emit('update:validate', $event.target.value)"
          @focus="this.resetError()"
          @update:modelValue="this.$emit('update:model-value', $event)" />
      </IconField>
      <label
        :for="theFieldID"
        :class="getShowLabelClasses()"
        >{{ theLabel }}</label
      >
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
    <IconField
      :pt="iconFieldPt"
      :ptOptions="iconFieldPtOptions"
      :unstyled="iconFieldUnstyled">
      <InputIcon
        :class="this.getIconClasses()"
        :pt="computedInputIconPt"
        :ptOptions="inputIconPtOptions"
        :unstyled="inputIconUnstyled" />
      <InputText
        :id="theFieldID"
        v-model="theValue"
        :class="this.getInputTextClasses()"
        :autofocus="autofocus"
        :disabled="disabled"
        :fluid="fluid"
        :inputmode="inputmode"
        :invalid="isError"
        :max="max"
        :maxlength="maxlength"
        :min="min"
        :minlength="minlength"
        :pattern="pattern"
        :placeholder="placeholder"
        :pt="pt"
        :ptOptions="ptOptions"
        :readonly="readonly"
        :required="required"
        :size="size"
        :step="step"
        :type="inputType"
        :unstyled="unstyled"
        :variant="variant"
        @blur="this.$emit('update:validate', $event.target.value)"
        @focus="this.resetError()"
        @update:modelValue="this.$emit('update:model-value', $event)" />
    </IconField>
    <SAHelpText
      :hasWhiteBackground="hasWhiteBackground"
      :helpText="helpText" />
  </template>
  <small
    v-if="isError"
    class="p-error"
    >{{ theErrorMessage }}</small
  >
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}

.floatlabel_white_background.p-floatlabel div:has(input) ~ label {
  color: #fff;
}

/*noinspection CssUnusedSymbol*/
.floatlabel_white_background.p-floatlabel div:has(input.p-filled) ~ label,
.floatlabel_white_background.p-floatlabel div:has(input:focus) ~ label {
  color: #000;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_white_background .p-inputtext::placeholder {
  color: transparent;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_white_background .p-inputtext.p-filled::placeholder,
.floatlabel_white_background .p-inputtext:focus-within::placeholder {
  color: var(--p-inputtext-placeholder-color);
}

/***** Dark background styles *****/

.floatlabel_dark_background.p-floatlabel input ~ label,
.floatlabel_dark_background.p-floatlabel input.p-filled ~ label,
.floatlabel_dark_background.p-floatlabel input:focus ~ label {
  color: #fff !important;
}
/* Override the PrimeVue styles for the float label */
.floatlabel_dark_background:has(input:focus) label {
  color: #fff !important;
}
/* Override the PrimeVue styles for the float label */
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background.p-floatlabel:has(input.p-filled) label {
  color: #fff !important;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background .p-inputtext::placeholder {
  color: transparent;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background .p-inputtext.p-filled::placeholder,
.floatlabel_dark_background .p-inputtext:focus-within::placeholder {
  color: var(--p-inputtext-placeholder-color) !important;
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

/*noinspection CssUnusedSymbol*/
.p-inputicon {
  position: absolute;
  top: 1.4rem;
  right: 0;
  border: none;
  cursor: pointer;
  font-size: 1.2rem;
  color: var(--vt-white);
  width: min-content;
}
/*noinspection CssUnusedSymbol*/
.extra_padding_left {
  padding-left: 2.5rem !important;
}
/*noinspection CssUnusedSymbol*/
.show_label {
  display: inline-block;
}
/*noinspection CssUnusedSymbol*/
.dont_show_label {
  display: none;
}
/*noinspection CssUnusedSymbol*/
.floatlabel_dark_background:has(.dont_show_label) .p-inputtext::placeholder {
  color: var(--p-inputtext-placeholder-color) !important;
}
/*noinspection CssUnusedSymbol*/
.fit_width {
  width: fit-content;
  align-self: flex-end;
}
</style>
