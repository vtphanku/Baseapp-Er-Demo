// Provides the SAEditor View. // @version 2.3.1_634_35aec13_2025-08-21_17:12:47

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
      const buttonOptions = [
        { key: 'showBoldButton', default: true },
        { key: 'showItalicButton', default: true },
        { key: 'showUnderlineButton', default: true },
        { key: 'showTextColorButton', default: false },
        { key: 'showBackgroundColorButton', default: false },
        { key: 'showNumberedListButton', default: false },
        { key: 'showBulletListButton', default: false },
        { key: 'showAlignTextButton', default: false },
        { key: 'showHyperlinkButton', default: false },
        { key: 'showInsertImageButton', default: false },
        { key: 'showClearFormatButton', default: false },
        { key: 'showHeadingSelector', default: false },
        { key: 'showTextStyleSelector', default: false }
      ];

      buttonOptions.forEach(opt => {
        if (this[opt.key] !== opt.default) {
          codeString += `\n ${'\t'.repeat(numTabsToUse)}:${opt.key}="${this[opt.key]}"`;
        }
      });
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
    }
  },

  /** Watch **/
  watch: {
    hasOutline: 'buildCode',
    hasIcon: 'buildCode',
    hasLabel: 'buildCode',
    asChild: 'buildCode',
    selectedOnWhiteBackground: 'buildCode',
    severity: 'buildCode',
    buttonType: 'buildCode',
    variant: 'buildCode',
    iconPosition: 'buildCode'
  }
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
        class="col-12 d-flex flex-row flex-wrap justify-content-between"
        style="gap: 1rem">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showBoldButton"
            label="Bold"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showBoldButton"
            name="showBoldButton"
            @update:modelValue="showBoldButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showItalicButton"
            label="Italic"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showItalicButton"
            name="showItalicButton"
            @update:modelValue="showItalicButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showUnderlineButton"
            label="Underline"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showUnderlineButton"
            name="showUnderlineButton"
            @update:modelValue="showUnderlineButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showTextColorButton"
            label="Text Color"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showTextColorButton"
            name="showTextColorButton"
            @update:modelValue="showTextColorButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showBackgroundColorButton"
            label="Background Color"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showBackgroundColorButton"
            name="showBackgroundColorButton"
            @update:modelValue="showBackgroundColorButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showNumberedListButton"
            label="Numbered List"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showNumberedListButton"
            name="showNumberedListButton"
            @update:modelValue="showNumberedListButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showBulletListButton"
            label="Bullet List"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showBulletListButton"
            name="showBulletListButton"
            @update:modelValue="showBulletListButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showAlignTextButton"
            label="Align Text"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showAlignTextButton"
            name="showAlignTextButton"
            @update:modelValue="showAlignTextButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showHyperlinkButton"
            label="Hyperlink"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showHyperlinkButton"
            name="showHyperlinkButton"
            @update:modelValue="showHyperlinkButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showInsertImageButton"
            label="Insert Image"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showInsertImageButton"
            name="showInsertImageButton"
            @update:modelValue="showInsertImageButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showClearFormatButton"
            label="Clear Format"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showClearFormatButton"
            name="showClearFormatButton"
            @update:modelValue="showClearFormatButton = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showHeadingSelector"
            label="Heading Selector"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showHeadingSelector"
            name="showHeadingSelector"
            @update:modelValue="showHeadingSelector = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showTextStyleSelector"
            label="Text Style Selector"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showTextStyleSelector"
            name="showTextStyleSelector"
            @update:modelValue="showTextStyleSelector = $event" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAEditor
              :fieldID="this.fieldID + '0'"
              :name="this.fieldID + '0'"
              :hasWhiteBackground="true"
              :showBoldButton="showBoldButton"
              :showItalicButton="showItalicButton"
              :showUnderlineButton="showUnderlineButton"
              :showTextColorButton="showTextColorButton"
              :showBackgroundColorButton="showBackgroundColorButton"
              :showNumberedListButton="showNumberedListButton"
              :showBulletListButton="showBulletListButton"
              :showAlignTextButton="showAlignTextButton"
              :showHyperlinkButton="showHyperlinkButton"
              :showInsertImageButton="showInsertImageButton"
              :showClearFormatButton="showClearFormatButton"
              :showHeadingSelector="showHeadingSelector"
              :showTextStyleSelector="showTextStyleSelector"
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
              :fieldID="this.fieldID + '1'"
              :name="this.fieldID + '1'"
              :hasWhiteBackground="false"
              :showBoldButton="showBoldButton"
              :showItalicButton="showItalicButton"
              :showUnderlineButton="showUnderlineButton"
              :showTextColorButton="showTextColorButton"
              :showBackgroundColorButton="showBackgroundColorButton"
              :showNumberedListButton="showNumberedListButton"
              :showBulletListButton="showBulletListButton"
              :showAlignTextButton="showAlignTextButton"
              :showHyperlinkButton="showHyperlinkButton"
              :showInsertImageButton="showInsertImageButton"
              :showClearFormatButton="showClearFormatButton"
              :showHeadingSelector="showHeadingSelector"
              :showTextStyleSelector="showTextStyleSelector"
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
