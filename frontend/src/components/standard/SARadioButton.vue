// Provides a radio button. // * @version 2.3.1_774_ad8b19d_2025-10-28_11:48:17
<script>
import RadioButton from 'primevue/radiobutton';

/*
Usage:

<SARadioButton
	:modelValue="enterModelValueHere"
	:hasError="false"
	:hasWhiteBackground="false"
	:showRadioButtonsVertically="true"
	:radioOptions="[
		{ label: 'Cheese', value: 'Cheese', name: 'pizza', fieldID: 'enterFieldIDHere' },
		{ label: 'Mushroom', value: 'Mushroom', name: 'pizza', fieldID: 'enterFieldIDHere' },
		{ label: 'Pepper', value: 'Pepper', name: 'pizza', fieldID: 'enterFieldIDHere' },
		{ label: 'Onion', value: 'Onion', name: 'pizza', fieldID: 'enterFieldIDHere' },
	]"
 	@update:modelValue="enterModelValueHere = $event"
 	@update:isError="this.v$.enterModelValueHere.$reset()"
 	@update:validate="this.v$.enterModelValueHere.$touch()"
/>
*/

export default {
  // Name of the component.
  name: 'SARadioButton',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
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
    hasError: {type: Boolean, default: false},
    hasWhiteBackground: {type: Boolean, default: false},
    numRadios: {type: Number, default: 1},
    radioOptions: {
      type: Array,
      // provide an array containing objects with label, value, name and fieldID properties
      default: () => [{label: 'Cheese', value: 'Cheese', name: 'pizza', fieldID: 'Cheese'}]
    },
    showRadioButtonsVertically: {type: Boolean, default: false},
    /**
     * The following props come directly from the RadioButton component in PrimeVue.
     */
    value: {type: [String, Number, Boolean, Object, null], default: null},
    modelValue: {type: [String, Number, Boolean, Object, null], default: null},
    defaultValue: {type: [String, Number, Boolean, Object, null], default: null},
    name: {type: String, default: null},
    binary: {type: Boolean, default: null},
    size: {type: String, default: null, validator: (value) => ['small', 'large'].includes(value)},
    invalid: {type: Boolean, default: false},
    disabled: {type: Boolean, default: false},
    variant: {
      type: String,
      default: null,
      validator: (value) => ['outlined', 'filled'].includes(value)
    },
    readonly: {type: Boolean, default: false},
    tabindex: {type: Number, default: 0},
    inputId: {type: String, default: null},
    inputStyle: {type: Object, default: null},
    inputClass: {type: [String, Object], default: null},
    ariaLabelledby: {type: String, default: null},
    ariaLabel: {type: String, default: null},
    formControl: {type: Object, default: null},
    dt: {type: null, default: null},
    pt: {type: Object, default: null},
    ptOptions: {type: null, default: null},
    unstyled: {type: Boolean, default: false}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value', 'update:validate'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    RadioButton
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
      if (this.hasError) classes += ' p-invalid';
      return classes;
    },
    /**
     * Returns the classes for the float label.
     * @returns {string}
     */
    getWrapperClasses() {
      let classes = 'radiobutton-wrapper';
      if (!this.hasWhiteBackground) {
        classes += ' dark';
      }
      return classes;
    },
    /**
     * Returns the classes for the vertical or horizontal layout.
     * @returns {string}
     */
    getVerticalOrHorizontalClasses() {
      let classes = 'd-flex flex-wrap';
      if (this.showRadioButtonsVertically) {
        classes += ' flex-column';
      } else {
        classes += ' flex-row';
      }
      return classes;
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
  <div class="d-flex flex-column">
    <div :class="this.getVerticalOrHorizontalClasses()">
      <div
        :class="this.getWrapperClasses()"
        v-for="(item, index) in radioOptions"
        :key="index">
        <RadioButton
          v-model="theValue"
          :value="item.value"
          :default-value="defaultValue"
          :name="item.name"
          :binary="binary"
          :size="size"
          :invalid="invalid"
          :disabled="disabled"
          :variant="variant"
          :readonly="readonly"
          :tabindex="tabindex"
          :inputId="item.fieldID"
          :inputStyle="inputStyle"
          :inputClass="inputClass"
          :aria-labelledby="ariaLabelledby"
          :aria-label="ariaLabel"
          :formControl="formControl"
          :dt="dt"
          :pt="pt"
          :pt-options="ptOptions"
          :unstyled="unstyled"
          :class="this.getClasses()"
          @keydown.space.prevent="this.$emit('update:model-value', $event)"
          @keydown.enter.prevent="this.$emit('update:model-value', $event)"
          @blur="this.$emit('update:validate', $event.target.value)"
          @focus="this.resetError()"
          @update:model-value="this.$emit('update:model-value', $event)" />
        <label :for="item.fieldID">{{ item.label }}</label>
      </div>
    </div>
    <small
      v-if="isError"
      class="p-error d-block-important"
      >{{ theErrorMessage }}</small
    >
  </div>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.radiobutton-wrapper {
  display: flex;
  flex-direction: row;
  justify-content: flex-start;
  align-items: center;
  gap: 1em;
  width: fit-content;
  margin: 0.4em;
  padding: 0.3rem;
  border-radius: 4px;
}
.radiobutton-wrapper label {
  margin-bottom: 0;
}

/*noinspection CssUnusedSymbol*/
.radiobutton-wrapper:has(.p-radiobutton-input:focus-within) {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.dark.radiobutton-wrapper:has(.p-radiobutton-input:focus-within) {
  outline: 2px dashed var(--vt-white);
  outline-offset: 3px;
}
.radiobutton-wrapper label {
  color: var(--text-color);
}
.dark.radiobutton-wrapper label {
  color: var(--vt-white);
}
</style>
