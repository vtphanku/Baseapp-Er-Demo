// Provides the SAEditor View. // @version 2.3.1_637_7d49508_2025-08-25_11:27:32

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SAEditor from '@/components/standard/SAEditor.vue';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue';
import CodeOutputSection from '@/components/CodeOutputSection.vue';
import SACheckbox from '@/components/standard/SACheckbox.vue';

export default {
  // Name of the component.
  name: 'SAEditorView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    this.toastError = toastError.bind(this);
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Editor View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'sa_editor_',
      hasError: false,
      textEditorOptions: {
        showBoldButton: true,
        showItalicButton: true,
        showUnderlineButton: true,
        showTextColorButton: false,
        showBackgroundColorButton: false,
        showNumberedListButton: false,
        showBulletListButton: false,
        showAlignTextButton: false,
        showHyperlinkButton: false,
        showInsertImageButton: false,
        showClearFormatButton: false,
        showHeadingSelector: false,
        showTextStyleSelector: false,
        showSizeSelector: false,
      },
      editorChangeNumber: 0
    };
  },

  /* Props */
  props: {},

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SACheckbox,
    CodeOutputSection,
    CopyToClipBoardIconButton,
    Toast,
    Fluid,
    SAEditor
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the Editor.
     * @returns {void}
     */
    buildCode() {
      let codeString = '';
      // noinspection VueMissingComponentImportInspection
      // start with the input text component
      codeString = `<SAEditor `;
      let numTabsToUse = 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}name="enterNameHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      // loop through the text editor options and add them to the code string if they are true
      for (const [key, value] of Object.entries(this.textEditorOptions)) {
        if (value) {
          codeString += `\n ${'\t'.repeat(numTabsToUse)}:${key}="${value}"`;
        }
      }
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`;
      codeString += `\n />`;
      this.code = codeString;
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground;
      this.buildCode();
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground;
      this.buildCode();
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
        });
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for that Editor.`);
        return;
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
        });
    },
    /** Updates the textEditorOptions based on the checkboxes **/
    updateTextEditorOptions(key, value) {
      this.textEditorOptions[key] = value;
      this.editorChangeNumber += 1;
    }
  },

  /** Watch **/
  watch: {},

};
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>Editor component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div
        class="col-12 d-flex flex-row flex-wrap justify-content-start"
        style="gap: 1rem">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showBoldButton"
            label="Bold"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showBoldButton"
            name="showBoldButton"
            @update:modelValue="updateTextEditorOptions('showBoldButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showItalicButton"
            label="Italic"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showItalicButton"
            name="showItalicButton"
            @update:modelValue="updateTextEditorOptions('showItalicButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showUnderlineButton"
            label="Underline"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showUnderlineButton"
            name="showUnderlineButton"
            @update:modelValue="updateTextEditorOptions('showUnderlineButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showTextColorButton"
            label="Text Color"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showTextColorButton"
            name="showTextColorButton"
            @update:modelValue="updateTextEditorOptions('showTextColorButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showBackgroundColorButton"
            label="Background Color"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showBackgroundColorButton"
            name="showBackgroundColorButton"
            @update:modelValue="updateTextEditorOptions('showBackgroundColorButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showNumberedListButton"
            label="Numbered List"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showNumberedListButton"
            name="showNumberedListButton"
            @update:modelValue="updateTextEditorOptions('showNumberedListButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showBulletListButton"
            label="Bullet List"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showBulletListButton"
            name="showBulletListButton"
            @update:modelValue="updateTextEditorOptions('showBulletListButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showAlignTextButton"
            label="Align Text"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showAlignTextButton"
            name="showAlignTextButton"
            @update:modelValue="updateTextEditorOptions('showAlignTextButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showHyperlinkButton"
            label="Hyperlink"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showHyperlinkButton"
            name="showHyperlinkButton"
            @update:modelValue="updateTextEditorOptions('showHyperlinkButton ', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showInsertImageButton"
            label="Insert Image"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showInsertImageButton"
            name="showInsertImageButton"
            @update:modelValue="updateTextEditorOptions('showInsertImageButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showClearFormatButton"
            label="Clear Format"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showClearFormatButton"
            name="showClearFormatButton"
            @update:modelValue="updateTextEditorOptions('showClearFormatButton', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showHeadingSelector"
            label="Heading Selector"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showHeadingSelector"
            name="showHeadingSelector"
            @update:modelValue="updateTextEditorOptions('showHeadingSelector', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showTextStyleSelector"
            label="Text Style Selector"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showTextStyleSelector"
            name="showTextStyleSelector"
            @update:modelValue="updateTextEditorOptions('showTextStyleSelector', $event)" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="textEditorOptions.showSizeSelector"
            label="Size Selector"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showSizeSelector"
            name="showSizeSelector"
            @update:modelValue="updateTextEditorOptions('showSizeSelector', $event)" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAEditor
              :key="editorChangeNumber"
              :fieldID="this.fieldID + '0'"
              :name="this.fieldID + '0'"
              :hasWhiteBackground="true"
              :showBoldButton="textEditorOptions.showBoldButton"
              :showItalicButton="textEditorOptions.showItalicButton"
              :showUnderlineButton="textEditorOptions.showUnderlineButton"
              :showTextColorButton="textEditorOptions.showTextColorButton"
              :showBackgroundColorButton="textEditorOptions.showBackgroundColorButton"
              :showNumberedListButton="textEditorOptions.showNumberedListButton"
              :showBulletListButton="textEditorOptions.showBulletListButton"
              :showAlignTextButton="textEditorOptions.showAlignTextButton"
              :showHyperlinkButton="textEditorOptions.showHyperlinkButton"
              :showInsertImageButton="textEditorOptions.showInsertImageButton"
              :showClearFormatButton="textEditorOptions.showClearFormatButton"
              :showHeadingSelector="textEditorOptions.showHeadingSelector"
              :showTextStyleSelector="textEditorOptions.showTextStyleSelector"
              :showSizeSelector="textEditorOptions.showSizeSelector"
              @update:modelValue="() => handleClick(true)" />
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-white-button"
          :hasWhiteBackground="true"
          @click="handleCopyToClipboard(true)" />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAEditor
              :key="editorChangeNumber"
              :fieldID="this.fieldID + '1'"
              :name="this.fieldID + '1'"
              :hasWhiteBackground="false"
              :showBoldButton="textEditorOptions.showBoldButton"
              :showItalicButton="textEditorOptions.showItalicButton"
              :showUnderlineButton="textEditorOptions.showUnderlineButton"
              :showTextColorButton="textEditorOptions.showTextColorButton"
              :showBackgroundColorButton="textEditorOptions.showBackgroundColorButton"
              :showNumberedListButton="textEditorOptions.showNumberedListButton"
              :showBulletListButton="textEditorOptions.showBulletListButton"
              :showAlignTextButton="textEditorOptions.showAlignTextButton"
              :showHyperlinkButton="textEditorOptions.showHyperlinkButton"
              :showInsertImageButton="textEditorOptions.showInsertImageButton"
              :showClearFormatButton="textEditorOptions.showClearFormatButton"
              :showHeadingSelector="textEditorOptions.showHeadingSelector"
              :showTextStyleSelector="textEditorOptions.showTextStyleSelector"
              @update:modelValue="() => handleClick(false)" />
          </div>
        </div>
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-dark-button"
          :hasWhiteBackground="false"
          @click="handleCopyToClipboard(false)" />
      </div>
    </div>
    <CodeOutputSection
      :code="code"
      @click="copyCode" />
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
}

.dark-background {
  background-color: var(--card-bg);
}
.custom-width {
  width: fit-content;
  padding: 0.5rem;
}
</style>
