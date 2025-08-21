// Provides a rich text editor. // * @version 2.3.1_634_35aec13_2025-08-21_17:12:47
<script>
import {getUID} from '@/composables/CI4Converters.js';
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
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
    if (this.modelValue) this.theValue = this.modelValue;
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theValue: '',
      theShowUnderlineButton: true,
      editorPassthroughOptions: {
        content: {class: this.hasWhiteBackground ? 'editor-white' : 'editor-dark'}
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
    fieldID: {type: String, default: ''},
    hasWhiteBackground: {type: Boolean, default: false},
    showBoldButton: {type: Boolean, default: true},
    showItalicButton: {type: Boolean, default: true},
    showUnderlineButton: {type: Boolean, default: true},
    showTextColorButton: {type: Boolean, default: false},
    showBackgroundColorButton: {type: Boolean, default: false},
    showNumberedListButton: {type: Boolean, default: false},
    showBulletListButton: {type: Boolean, default: false},
    showAlignTextButton: {type: Boolean, default: false},
    showHyperlinkButton: {type: Boolean, default: false},
    showInsertImageButton: {type: Boolean, default: false},
    showClearFormatButton: {type: Boolean, default: false},
    showHeadingSelector: {type: Boolean, default: false},
    showTextStyleSelector: {type: Boolean, default: false},
    /**
     * The following props come directly from the InputText component in PrimeVue.
     */
    modelValue: {type: [null, String], default: null},
    name: {type: [null, String], default: null},
    placeholder: {type: [null, String], default: null},
    readonly: {type: Boolean, default: false},
    invalid: {type: Boolean, default: false},
    formats: {type: Array, default: null},
    editorStyle: {type: [null, Object], default: null},
    modules: {type: [null, Object], default: null},
    formControl: {type: Object, default: null},
    dt: {type: [null, Object], default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    unstyled: {type: Boolean, default: false}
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
      let classes = '';
      if (this.hasWhiteBackground) {
        classes += ' outline-color';
      } else {
        classes += ' outline-color-for-dark';
      }
      if (this.hasError) classes += ' p-invalid';
      return classes;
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
      this.$emit('update:modelValue', newValue);
    },
    showBoldButton(val) {
      // Add logic if needed when bold button visibility changes
    },
    showItalicButton(val) {
      // Add logic if needed when italic button visibility changes
    },
    showUnderlineButton(val) {
      this.theShowUnderlineButton = val;
    },
    showTextColorButton(val) {
      // Add logic if needed when text color button visibility changes
    },
    showBackgroundColorButton(val) {
      // Add logic if needed when background color button visibility changes
    },
    showNumberedListButton(val) {
      // Add logic if needed when numbered list button visibility changes
    },
    showBulletListButton(val) {
      // Add logic if needed when bullet list button visibility changes
    },
    showAlignTextButton(val) {
      // Add logic if needed when align text button visibility changes
    },
    showHyperlinkButton(val) {
      // Add logic if needed when hyperlink button visibility changes
    },
    showInsertImageButton(val) {
      // Add logic if needed when insert image button visibility changes
    },
    showClearFormatButton(val) {
      // Add logic if needed when clear format button visibility changes
    },
    showHeadingSelector(val) {
      // Add logic if needed when heading selector visibility changes
    },
    showTextStyleSelector(val) {
      // Add logic if needed when text style selector visibility changes
    }
  },
  computed: {
    /**
     * Computes the pass-through options for the component.
     * @returns {object} The computed pass-through options.
     */
    mergedPtOptions() {
      return {
        ...this.editorPassthroughOptions,
        ...(this.pt || {}),
        ...(this.ptOptions || {})
      };
    }
  }
};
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
    :pt="mergedPtOptions"
    :unstyled="unstyled"
    @update:modelValue="this.$emit('update:modelValue', $event)">
    <template v-slot:toolbar>
      <span class="ql-formats">
        <button
          v-if="showBoldButton"
          v-tooltip.bottom="'Bold'"
          class="ql-bold"></button>
        <button
          v-if="showItalicButton"
          v-tooltip.bottom="'Italic'"
          class="ql-italic"></button>
        <button
          v-if="theShowUnderlineButton"
          v-tooltip.bottom="'Underline'"
          class="ql-underline"></button>
        <button
          v-if="showTextColorButton"
          v-tooltip.bottom="'Text Color'"
          class="ql-color"></button>
        <button
          v-if="showBackgroundColorButton"
          v-tooltip.bottom="'Background Color'"
          class="ql-background"></button>
        <button
          v-if="showNumberedListButton"
          v-tooltip.bottom="'Numbered List'"
          class="ql-list"
          value="ordered"></button>
        <button
          v-if="showBulletListButton"
          v-tooltip.bottom="'Bullet List'"
          class="ql-list"
          value="bullet"></button>
        <button
          v-if="showAlignTextButton"
          v-tooltip.bottom="'Align Text'"
          class="ql-align"></button>
        <button
          v-if="showHyperlinkButton"
          v-tooltip.bottom="'Hyperlink'"
          class="ql-link"></button>
        <button
          v-if="showInsertImageButton"
          v-tooltip.bottom="'Insert Image'"
          class="ql-image"></button>
        <button
          v-if="showClearFormatButton"
          v-tooltip.bottom="'Clear Format'"
          class="ql-clean"></button>
        <select
          v-if="showHeadingSelector"
          v-tooltip.bottom="'Heading'"
          class="ql-header">
          <option selected></option>
          <option value="1"></option>
          <option value="2"></option>
        </select>
        <select
          v-if="showTextStyleSelector"
          v-tooltip.bottom="'Text Style'"
          class="ql-font">
          <option selected></option>
          <option value="serif"></option>
          <option value="monospace"></option>
        </select>
      </span>
    </template>
  </Editor>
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
