// Provides a rich text editor. // * @version 2.0.0_383_36ea9b9_2025-05-19_11:46:58
<script>
import { getUID } from '@/composables/CI4Converters.js'
import Editor from 'primevue/editor';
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
  name: 'SAEditor',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
    if (this.modelValue) this.theValue = this.modelValue
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theValue: '',
    }
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    fieldID: { type: String, default: '' },
    hasWhiteBackground: { type: Boolean, default: false },
    /**
     * The following props come directly from the InputText component in PrimeVue.
     */
    modelValue: { type: [null, String], default: null },
    name: { type: [null, String], default: null },
    placeholder: { type: [null, String], default: null },
    readonly: { type: Boolean, default: false },
    invalid: { type: Boolean, default: false },
    formats: { type: Array, default: null },
    editorStyle: { type: [null, Object], default: null },
    modules: { type: [null, Object], default: null },
    formControl: { type: Object, default: null },
    dt: { type: [null, Object], default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    unstyled: { type: Boolean, default: false },
  },

  /* Emits */
  emits: ['update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Editor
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
  }
}
</script>

<template>
    <Editor
      v-model="theValue"
      :class="this.getClasses()"
      :placeholder="placeholder"
      :readonly="readonly"
      :invalid="invalid"
      :formats="formats"
      :editorStyle="editorStyle"
      :modules="modules"
      :formControl="formControl"
      :dt="dt"
      :id="theFieldID"
      :name="name"
      :pt="pt"
      :ptOptions="ptOptions"
      :unstyled="unstyled"
      @update:model-value="this.$emit('update:model-value', $event)"
    />
</template>

<style scoped>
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
</style>
