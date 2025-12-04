// Provides a Yes/No SelectButton component. // * @version 2.3.1_795_c652b95_2025-12-04_09:38:49
<script>
import {getUID} from '@/composables/CI4Converters.js';
import SelectButton from 'primevue/selectbutton';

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
  name: 'SAYesNoSelectButton',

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
      theErrorMessage: 'required'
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
    fullWidthLabel: {type: Boolean, default: false},
    allowVerticalLayout: {type: Boolean, default: false},
    allowHorizontalScroll: {type: Boolean, default: false},
    required: {type: [Boolean, null], default: null},
    showLabel: {type: Boolean, default: true},
    /**
     * The following props come directly from the SelectButton component in PrimeVue.
     */
    modelValue: {type: [null, String], default: null},
    name: String,
    options: {type: Array, required: true},
    optionLabel: {type: [String, Function], default: 'label'},
    optionValue: {type: [String, Function], default: 'value'},
    optionDisabled: {type: [String, Function], default: null},
    maxWidth: {type: Boolean, default: false},
    multiple: {type: Boolean, default: false},
    disabled: Boolean,
    dataKey: {type: [null, String], default: null},
    allowEmpty: {type: Boolean, default: false},
    ariaLabelledby: {type: [null, String], default: null},
    size: {type: null, default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    loading: Boolean
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'change'],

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
      let classes = '';
      if (this.hasWhiteBackground) {
        classes += ' label_white_background';
      } else {
        classes += ' label_dark_background';
      }
      if (this.fullWidthLabel) {
        classes += ' full_width_label';
      }
      return classes;
    },
    /**
     * Returns the classes for the wrapper.
     * @returns {string}
     */
    getWrapperClasses() {
      let classes = '';
      if (this.allowVerticalLayout) {
        classes += ' select_button_wrapper_responsive';
      } else if (this.allowHorizontalScroll) {
        classes += ' select_button_wrapper_scrollable';
      }
      return classes;
    },
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (this.maxWidth) classes += ' max_width';
      if (!this.hasWhiteBackground) {
        classes += ' dark';
      }
      if (this.hasError) classes += ' p-invalid';
      return classes;
    },
    /**
     * Returns the classes that whether to show the label.
     * @returns {string}
     */
    getShowLabelClasses() {
      return this.showLabel ? 'show_label' : 'dont_show_label';
    },
    /**
     * Resets the error state.
     */
    resetError() {
      this.isError = false;
      this.$emit('update:is-error');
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
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    hasError(newVal) {
      this.isError = newVal;
      this.theErrorMessage = this.$props.errorMessage;
    }
  }
};
</script>

<template>
  <label
    :for="theFieldID"
    :class="[getLabelClasses(), getShowLabelClasses()]">
    <span
      v-if="required"
      class="required"
      >*</span
    >{{ ' ' + theLabel }}
  </label>
  <div :class="this.getWrapperClasses()">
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
      @change="(event) => this.$emit('change', event)"
      @blur="this.$emit('update:model-value', $event.target.value)"
      @focus="this.resetError()" />
  </div>
  <small
    v-if="isError"
    class="p-error mt-2"
    >{{ theErrorMessage }}</small
  >
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.select_button_wrapper_scrollable {
  overflow-x: auto;
  scrollbar-color: #d1d1d1 #2c2c2c;
  padding: 0.5rem 0;
}
/*noinspection CssUnusedSymbol*/
.select_button_wrapper_responsive {
  container-type: inline-size;
}
/*noinspection CssUnusedSymbol*/
.full_width_label {
  display: block;
  width: 100%;
}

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
/*noinspection CssUnusedSymbol*/
.show_label {
  display: inline-block;
}
/*noinspection CssUnusedSymbol*/
.dont_show_label {
  display: none;
}
</style>
