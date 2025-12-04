// Provides the SASelectButton View. // @version 2.3.1_792_2c8b4e3_2025-12-04_09:30:27

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SASelectButton from '@/components/standard/SASelectButton.vue';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue';
import CodeOutputSection from '@/components/CodeOutputSection.vue';

export default {
  // Name of the component.
  name: 'SASelectButtonView',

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
      pageTitle: 'SA Select View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'first_name',
      label: 'Please select a city',
      inputType: 'text',
      hasError: false,
      selectedCity1: null,
      selectedCity2: null,
      selectedCity3: null,
      allowVerticalLayout: false,
      allowHorizontalScroll: false,
      fullWidthLabel: false,
      cities: [
        {name: 'New York', id: 'NY'},
        {name: 'Rome', id: 'RM'},
        {name: 'London', id: 'LDN'},
        {name: 'Istanbul', id: 'IST'},
        {name: 'Paris', id: 'PRS'}
      ]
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
    CopyToClipBoardIconButton,
    SACheckbox,
    Toast,
    Fluid,
    SASelectButton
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
      // noinspection VueMissingComponentImportInspection
      codeString = `<SASelectButton `;
      let numTabsToUse = 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterLabelHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:options="cities"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionLabel="name"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionValue="id"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.enterModelValueHere.$error"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fullWidthLabel="${this.fullWidthLabel}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:allowVerticalLayout="${this.allowVerticalLayout}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:allowHorizontalScroll="${this.allowHorizontalScroll}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:disabled="this.pageLoading"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`;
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
     * @param {boolean} whiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleCopyToClipboard(whiteBackground = false) {
      this.selectedOnWhiteBackground = whiteBackground;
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
        this.toastError(`Please click on the clipboard icons to generate code for that
        SelectButton component.`);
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
    /**
     * Handles selecting the vertical layout option.
     * @param {boolean} value - The value of the checkbox.
     */
    handleSelectingVerticalLayout(value) {
      this.allowVerticalLayout = value;
      if (value) {
        this.allowHorizontalScroll = false;
      }
    },
    /**
     * Handles selecting the horizontal scroll option.
     * @param {boolean} value - The value of the checkbox.
     */
    handleSelectingHorizontalScroll(value) {
      this.allowHorizontalScroll = value;
      if (value) {
        this.allowVerticalLayout = false;
      }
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
        <h2>SelectButton component</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="hasError"
            label="Has Error?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="hasErrorCheckbox"
            name="hasErrorCheckbox"
            @update:modelValue="hasError = $event" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="fullWidthLabel"
            label="Full Width Label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="fullWidthLabel"
            name="fullWidthLabel"
            @update:modelValue="fullWidthLabel = $event" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <p class="mb-2">
          <b>Select one of two options below for responsiveness but NOT both (or keep both options unchecked):</b>
        </p>
      </div>
      <div class="col-12">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="allowVerticalLayout"
            label="1) Allow Vertical Layout on Small Screens?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="allowVerticalLayout"
            name="allowVerticalLayout"
            @update:modelValue="handleSelectingVerticalLayout($event)" />
        </div>
      </div>
      <div class="col-12">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="allowHorizontalScroll"
            label="2) Allow Scrolling on Small Screens?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="allowHorizontalScroll"
            name="allowHorizontalScroll"
            @update:modelValue="handleSelectingHorizontalScroll($event)" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6">
            <SASelectButton
              :modelValue="selectedCity1"
              :label="this.label"
              :fieldID="this.fieldID + '1'"
              :hasError="hasError"
              :hasWhiteBackground="true"
              :fullWidthLabel="fullWidthLabel"
              :options="cities"
              :allowVerticalLayout="allowVerticalLayout"
              :allowHorizontalScroll="allowHorizontalScroll"
              option-label="name"
              option-value="id"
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
          <div class="col-12 col-md-6">
            <SASelectButton
              :modelValue="selectedCity2"
              :label="this.label"
              :fieldID="this.fieldID + '2'"
              :hasError="hasError"
              :fullWidthLabel="fullWidthLabel"
              :options="cities"
              :maxWidth="true"
              :allowVerticalLayout="allowVerticalLayout"
              :allowHorizontalScroll="allowHorizontalScroll"
              option-label="name"
              option-value="id"
              @update:modelValue="() => handleClick(false)" />
          </div>
          <div class="col-12 col-md-6 mt-4 mt-md-0">
            <SASelectButton
              :modelValue="selectedCity3"
              :label="this.label"
              :fieldID="this.fieldID + '3'"
              :hasError="hasError"
              :fullWidthLabel="fullWidthLabel"
              :options="cities"
              :maxWidth="true"
              :allowVerticalLayout="allowVerticalLayout"
              :allowHorizontalScroll="allowHorizontalScroll"
              option-label="name"
              option-value="id"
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

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
