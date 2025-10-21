// Provides the SAFileUpload View. // @version 2.3.1_630_79e8e1f_2025-08-21_11:09:03

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SAFileUpload from '@/components/standard/SAFileUpload.vue';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import {useVuelidate} from '@vuelidate/core';
import CodeOutputSection from '@/components/CodeOutputSection.vue';
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue';

export default {
  // Name of the component.
  name: 'SAFileUploadView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    const v$ = useVuelidate();
    return {v$};
  },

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
      pageTitle: 'SA FileUpload View',
      code: '',
      selectedOnWhiteBackground: false,
      includeInstructionsAtTop: true,
      includeInstructionsAtBottom: true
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
    CopyToClipBoardIconButton,
    CodeOutputSection,
    Toast,
    Fluid,
    SAFileUpload,
    SACheckbox
  },

  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true,
    $lazy: true
  },

  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {};
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = '';
      codeString = `<SAFileUpload `;
      let numTabsToUse = 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:includeInstructionsAtTop="${this.includeInstructionsAtTop}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:includeInstructionsAtBottom="${this.includeInstructionsAtBottom}"`;
      codeString += `\n >`;
      if (this.includeInstructionsAtTop) {
        codeString += `\n ${'\t'.repeat(numTabsToUse + 1)}<template #top-instructions>`;
        codeString += `\n ${'\t'.repeat(numTabsToUse + 2)}<!-- Your top instructions here -->`;
        codeString += `\n ${'\t'.repeat(numTabsToUse + 1)}</template>`;
      }
      if (this.includeInstructionsAtBottom) {
        codeString += `\n ${'\t'.repeat(numTabsToUse + 1)}<template #bottom-instructions>`;
        codeString += `\n ${'\t'.repeat(numTabsToUse + 2)}<!-- Your bottom instructions here -->`;
        codeString += `\n ${'\t'.repeat(numTabsToUse + 1)}</template>`;
      }
      codeString += `\n</SAFileUpload>`;
      this.code = codeString;
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false) {
      console.log(isOnWhiteBackground);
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
        this.toastError(`Please click on the clipboard icons to generate code for that FileUpload.`);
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
  watch: {}
};
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>FileUpload component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="selectedOnWhiteBackground"
            label="On White Background?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="selectedOnWhiteBackground"
            name="selectedOnWhiteBackground"
            @update:modelValue="selectedOnWhiteBackground = $event" />
        </div>
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="includeInstructionsAtTop"
            label="Include the Instructions at the top?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="includeInstructionsAtTop"
            name="includeInstructionsAtTop"
            @update:modelValue="includeInstructionsAtTop = $event" />
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="includeInstructionsAtBottom"
            label="Include the Instructions at the bottom?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="includeInstructionsAtBottom"
            name="includeInstructionsAtBottom"
            @update:modelValue="includeInstructionsAtBottom = $event" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div
        :class="`col-12 p-4 position-relative ${selectedOnWhiteBackground ? 'white-background' : 'dark-background'}`">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAFileUpload
              :hasWhiteBackground="selectedOnWhiteBackground"
              :includeInstructionsAtTop="includeInstructionsAtTop"
              :includeInstructionsAtBottom="includeInstructionsAtBottom">
              <template #top-instructions>
                <div class="col-12 mt-4">
                  <span><strong>File Upload Instructions:</strong></span>
                  <p class="mb-0">
                    <em>Upload a screenshot or a document that shows proof of training completion below:</em>
                  </p>
                  <ol>
                    <li>
                      Drag and drop files in the provided area or click on "Choose" button to select the files you wish
                      to upload.
                    </li>
                    <li>Click on "Upload" button to actually upload the selected files.</li>
                  </ol>
                </div>
              </template>
              <template #bottom-instructions>
                <div class="col-12 mt-4 mt-md-2">
                  <p class="mb-0"><em>To select multiple files at once:</em></p>
                  <ul>
                    <li>Mac Users - Hold the 'Command' button while clicking files.</li>
                    <li>PC Users - Hold down the 'Control' button while clicking files.</li>
                  </ul>
                </div>
              </template>
            </SAFileUpload>
          </div>
        </div>
        <CopyToClipBoardIconButton
          :fieldID="`copy-to-clipboard-${selectedOnWhiteBackground ? 'white' : 'dark'}-button`"
          :hasWhiteBackground="false"
          @click="handleCopyToClipboard(selectedOnWhiteBackground)" />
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
/*noinspection CssUnusedSymbol*/
.white-background {
  background-color: white;
  box-shadow: 0 0 4px 3px rgba(0, 0, 0, 0.1);
}

/*noinspection CssUnusedSymbol*/
.dark-background {
  background-color: var(--card-bg);
}

.custom-width {
  width: fit-content;
  padding: 0.5rem;
}

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
