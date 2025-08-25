// Provides a rich text editor. // * @version 2.3.1_637_7d49508_2025-08-25_11:27:32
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
      editorPassthroughOptions: {
        link: { class: '--vt-maroon'},
        content: {class: this.hasWhiteBackground ? 'editor-white' : 'editor-dark'}
      },
      showTextColorPicker: false,
      showBackgroundColorPicker: false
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
    showSizeSelector: {type: Boolean, default: false},
    /**
     * The following props come directly from the InputText component in PrimeVue.
     */
    modelValue: {type: [null, String], default: null},
    name: {type: [null, String], default: null},
    placeholder: {type: [null, String], default: null},
    readonly: {type: Boolean, default: false},
    invalid: {type: Boolean, default: false},
    formats: {type: Array, default: null},
    editorStyle: {type: String, default: 'height: 320px'},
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
    },
    /**
     * Computes the modules for the editor.
     * If no modules prop is provided, it builds one based on the button props.
     * @returns {object} The computed modules.
     */
    dynamicModules() {
      const toolbar = [];

      // Header selector. Adds headings 1-6 and normal text.
      if (this.showHeadingSelector) {
        toolbar.push([{ 'header': [1, 2, 3, 4, 5, 6, false] }]);
      }

      // Text style selector. Add 'sans-serif', 'serif', 'monospace' if needed.
      if (this.showTextStyleSelector) {
        toolbar.push([{ font: [] }]);
      }

      // Basic formatting
      const basic = [];
      if (this.showBoldButton) basic.push('bold');
      if (this.showItalicButton) basic.push('italic');
      if (this.showUnderlineButton) basic.push('underline');
      if (basic.length) toolbar.push(basic);

      // Color pickers
      const colors = [];
      if (this.showTextColorButton) colors.push({ color: [] });
      if (this.showBackgroundColorButton) colors.push({ background: [] });
      if (colors.length) toolbar.push(colors);

      // Lists
      const lists = [];
      if (this.showNumberedListButton) lists.push({ list: 'ordered' });
      if (this.showBulletListButton) lists.push({ list: 'bullet' });
      if (lists.length) toolbar.push(lists);

      // Alignment
      if (this.showAlignTextButton) {
        toolbar.push([{ align: [] }]);
      }

      // Hyperlink and image
      const linkAndImageArray = [];
      // Hyperlink
      if (this.showHyperlinkButton) {
        linkAndImageArray.push('link');
      }
      // Insert image
      if (this.showInsertImageButton) {
        linkAndImageArray.push('image');
      }
      if (linkAndImageArray.length) {
        toolbar.push(linkAndImageArray);
      }

      const sizeArray = [];
      sizeArray.push({ size: ['small', false, 'large', 'huge'] });
      if (this.showSizeSelector) {
        toolbar.push(sizeArray);
      }

      // Clear formatting
      if (this.showClearFormatButton) {
        toolbar.push(['clean']);
      }

      return {
        toolbar: toolbar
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
    :modules="dynamicModules"
    :formControl="formControl"
    :dt="dt"
    :id="theFieldID"
    :name="name"
    :pt="mergedPtOptions"
    :unstyled="unstyled"
    @update:modelValue="this.$emit('update:modelValue', $event)">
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
