// Provides the SAToast View. // @version 2.3.1_654_04b37bf_2025-08-26_10:37:12

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import Checkbox from 'primevue/checkbox';
import Toast from 'primevue/toast';
import {toastError, toastInfo, toastSuccess, toastMessage} from '@/composables/ToastHandlers.js';
import SAButton from '@/components/standard/SAButton.vue';
import SAInputNumber from '@/components/standard/SAInputNumber.vue';
import CodeOutputSection from '@/components/CodeOutputSection.vue';

export default {
  // Name of the component.
  name: 'SAToastView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
    this.toastError = toastError.bind(this);
    this.toastInfo = toastInfo.bind(this);
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Toast View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'first_name',
      label: 'Please select a city',
      messageSeverity: 'success',
      messageSummary: 'Success',
      messageDetail: 'The message was successful.',
      messageSticky: false,
      messageLife: 3000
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
    CodeOutputSection,
    SAButton,
    Toast,
    Fluid,
    Checkbox,
    SAInputNumber
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastSuccess,
    toastError,
    toastInfo,
    toastMessage,
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      let codeString = '';

      // Show a comment saying import the component
      codeString += `import { toastMessage } from '@/composables/ToastHandlers.js'`;
      codeString += `\n`;
      codeString += `methods: {`;
      codeString += `\n\t  /** @inheritDoc **/`;
      codeString += `\n\t  toastMessage,`;
      codeString += `\n\t ... rest of your code`;
      codeString += `\n},`;
      // show a button component's code with onClick event
      codeString += `\n`;
      codeString += `\n <SAButton `;
      codeString += `\n\t fieldID="${this.fieldID}"`;
      codeString += `\n\t label="${this.label}"`;
      codeString += `\n\t :hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      codeString += `\n\t :hasError="${this.hasError}"`;
      if (this.messageSticky) {
        codeString += `\n\t :onClick="() => { this.toastMessage('${this.messageSeverity}', '${this.messageSummary}', '${this.messageDetail}', ${this.messageSticky}) }"`;
      } else if (parseInt(this.messageLife) !== 3000) {
        codeString += `\n\t :onClick="() => { this.toastMessage('${this.messageSeverity}', '${this.messageSummary}', '${this.messageDetail}', ${this.messageSticky}, ${this.messageLife}) }"`;
      } else {
        codeString += `\n\t :onClick="() => { this.toastMessage('${this.messageSeverity}', '${this.messageSummary}', '${this.messageDetail}') }"`;
      }
      codeString += `\n />`;
      this.code = codeString;
    },
    /**
     * Shows a success toast message
     * @returns {void}
     */
    showSuccess() {
      this.messageSeverity = 'success';
      this.messageSummary = 'Success message';
      this.messageDetail = 'The message was successful.';
      this.buildCode();
      this.toastMessage(
        this.messageSeverity,
        this.messageSummary,
        this.messageDetail,
        this.messageSticky,
        this.messageLife
      );
    },
    /**
     * Shows an info toast message.
     * @description This method is used to show an info toast message and show the code for it.
     * @returns {void}
     */
    showInfo() {
      this.messageSeverity = 'info';
      this.messageSummary = 'Info message';
      this.messageDetail = 'The message was informational.';
      this.buildCode();
      this.toastMessage(
        this.messageSeverity,
        this.messageSummary,
        this.messageDetail,
        this.messageSticky,
        this.messageLife
      );
    },
    /**
     * Shows a warning toast message.
     * @description This method is used to show a warning toast message and show the code for it.
     * @returns {void}
     */
    showWarn() {
      this.messageSeverity = 'warn';
      this.messageSummary = 'Warning message';
      this.messageDetail = 'The message was a warning!';
      this.buildCode();
      this.toastMessage(
        this.messageSeverity,
        this.messageSummary,
        this.messageDetail,
        this.messageSticky,
        this.messageLife
      );
    },
    /**
     * Shows an error toast message.
     * @description This method is used to show an error toast message and show the code for it.
     * @returns {void}
     */
    showError() {
      this.messageSeverity = 'error';
      this.messageSummary = 'Error message';
      this.messageDetail = 'The message was an error!';
      this.buildCode();
      this.toastMessage(
        this.messageSeverity,
        this.messageSummary,
        this.messageDetail,
        this.messageSticky,
        this.messageLife
      );
    },
    /**
     * Shows a secondary toast message.
     * @description This method is used to show a secondary toast message and show the code for it.
     * @returns {void}
     */
    showSecondary() {
      this.messageSeverity = 'secondary';
      this.messageSummary = 'Secondary message';
      this.messageDetail = 'The message was secondary!';
      this.buildCode();
      this.toastMessage(
        this.messageSeverity,
        this.messageSummary,
        this.messageDetail,
        this.messageSticky,
        this.messageLife
      );
    },
    /**
     * Shows a contrast toast message.
     * @description This method is used to show a contrast toast message and show the code for it.
     * @returns {void}
     */
    showContrast() {
      this.messageSeverity = 'contrast';
      this.messageSummary = 'Contrast message';
      this.messageDetail = 'The message was constrasting!';
      this.buildCode();
      this.toastMessage(
        this.messageSeverity,
        this.messageSummary,
        this.messageDetail,
        this.messageSticky,
        this.messageLife
      );
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the buttons themselves to generate code for such toasts.`);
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
        <h2>Toast component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label
            for="messageSticky"
            class="mr-2">
            Message sticky?
          </label>
          <Checkbox
            v-model="messageSticky"
            binary
            inputId="messageSticky" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <SAInputNumber
          v-model="messageLife"
          :min="0"
          :step="1000"
          label="Message life (duration)"
          :has-white-background="true"
          inputId="messageLife" />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4">
        <div class="row mt-4 mb-4">
          <div
            class="col-6 col-lg-3 d-flex justify-content-between"
            style="gap: 1rem">
            <SAButton
              label="Success"
              :has-white-background="true"
              type="button"
              severity="success"
              @click="showSuccess" />
            <SAButton
              label="Info"
              :has-white-background="true"
              type="button"
              severity="info"
              @click="showInfo" />
            <SAButton
              label="Warn"
              :has-white-background="true"
              type="button"
              severity="warn"
              @click="showWarn" />
            <SAButton
              label="Error"
              :has-white-background="true"
              type="button"
              severity="danger"
              @click="showError" />
            <SAButton
              label="Secondary"
              :has-white-background="true"
              type="button"
              severity="secondary"
              @click="showSecondary" />
            <SAButton
              label="Contrast"
              :has-white-background="true"
              type="button"
              severity="contrast"
              @click="showContrast" />
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4">
        <div class="row mt-4 mb-4">
          <div
            class="col-6 col-lg-3 d-flex justify-content-between"
            style="gap: 1rem">
            <SAButton
              label="Success"
              type="button"
              severity="success"
              @click="showSuccess" />
            <SAButton
              label="Info"
              type="button"
              severity="info"
              @click="showInfo" />
            <SAButton
              label="Warn"
              type="button"
              severity="warn"
              @click="showWarn" />
            <SAButton
              label="Error"
              type="button"
              severity="danger"
              @click="showError" />
            <SAButton
              label="Secondary"
              type="button"
              severity="secondary"
              @click="showSecondary" />
            <SAButton
              label="Contrast"
              type="button"
              severity="contrast"
              @click="showContrast" />
          </div>
        </div>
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

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
textarea {
  min-height: 400px;
}
</style>
