// Provides the SAIconField View. // @version 2.3.1_680_96da8f0_2025-10-01_11:45:31

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SAIconField from '@/components/standard/SAIconField.vue';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import {minLength, required} from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import CodeOutputSection from '@/components/CodeOutputSection.vue';
import BackgroundContainer from '@/components/BackgroundContainer.vue';

export default {
  // Name of the component.
  name: 'SAIconFieldView',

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
      pageTitle: 'SA IconField View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'first_name',
      label: 'Please enter your first name',
      inputType: 'text',
      hasError: false,
      floatTheLabel: true,
      showHelpText: false,
      helpText:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
      inputTextValue1: '',
      inputTextValue2: '',
      showPlaceholder: true,
      showLabel: false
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
    BackgroundContainer,
    CodeOutputSection,
    SACheckbox,
    Toast,
    Fluid,
    SAIconField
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
    return {
      inputTextValue1: {
        required,
        minLength: minLength(3)
      },
      inputTextValue2: {
        required,
        minLength: minLength(3)
      }
    };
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
      // start with the input text component
      codeString = `<SAIconField `;
      let numTabsToUse = 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:model-value="enterModelValueHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterLabelHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}type="${this.inputType}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="this.v$.enterModelValueHere.$error"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:errorMessage="this.v$.enterModelValueHere.$errors[0]?.$message"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:disabled="this.pageLoading"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:floatTheLabel="${this.floatTheLabel}"`;
      codeString += `\n${'\t'.repeat(numTabsToUse)}icon="pi pi-search"`;
      if (this.showHelpText) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}helpText="Add some help text here"`;
      }
      if (this.showPlaceholder) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}placeholder="Hello"`;
      }
      if (this.showLabel) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}:showLabel="${this.showLabel}"`;
      }
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`;
      codeString += `\n />`;
      this.code = codeString;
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
        this.toastError(`Please click on the clipboard icons to generate code for that IconField.`);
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
        <h2>IconField component</h2>
      </div>
    </div>
    <div class="row mt-4">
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
            :modelValue="floatTheLabel"
            label="Float the label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="floatTheLabel"
            name="floatTheLabel"
            @update:modelValue="floatTheLabel = $event" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showHelpText"
            label="Show Help Text?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showHelpText"
            name="showHelpText"
            @update:modelValue="showHelpText = $event" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showPlaceholder"
            label="Show Placeholder?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showPlaceholder"
            name="showPlaceholder"
            @update:modelValue="showPlaceholder = $event" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showLabel"
            label="Show Label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showLabel"
            name="showLabel"
            @update:modelValue="showLabel = $event" />
        </div>
      </div>
    </div>
    <BackgroundContainer
      :hasWhiteBackground="true"
      @click="handleCopyToClipboard(true)">
      <SAIconField
        :modelValue="inputTextValue1"
        :label="this.label"
        :fieldID="this.fieldID + '1'"
        :inputType="this.inputType"
        :hasError="this.v$.inputTextValue1.$error || this.hasError"
        :errorMessage="this.v$.inputTextValue1.$errors[0]?.$message || 'An error occurred'"
        :hasWhiteBackground="true"
        :helpText="showHelpText ? this.helpText : ''"
        :floatTheLabel="floatTheLabel"
        :placeholder="showPlaceholder ? 'Search' : ''"
        :showLabel="showLabel"
        @update:modelValue="inputTextValue1 = $event"
        @update:isError="this.v$.inputTextValue1.$reset()"
        @update:validate="this.v$.inputTextValue1.$touch()" />
    </BackgroundContainer>
    <BackgroundContainer
      :hasWhiteBackground="false"
      @click="handleCopyToClipboard(false)">
      <SAIconField
        :modelValue="inputTextValue2"
        label="Short Label Awesome!"
        :fieldID="this.fieldID + '2'"
        :inputType="this.inputType"
        :hasError="this.v$.inputTextValue2.$error || this.hasError"
        :errorMessage="this.v$.inputTextValue2.$errors[0]?.$message || 'An error occurred'"
        :hasWhiteBackground="false"
        :helpText="showHelpText ? this.helpText : ''"
        :floatTheLabel="floatTheLabel"
        :placeholder="showPlaceholder ? 'Username' : ''"
        :showLabel="showLabel"
        icon="pi pi-user"
        @update:modelValue="inputTextValue2 = $event"
        @update:isError="this.v$.inputTextValue2.$reset()"
        @update:validate="this.v$.inputTextValue2.$touch()" />
    </BackgroundContainer>
    <CodeOutputSection
      :code="code"
      @click="copyCode" />
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.custom-width {
  width: fit-content;
  padding: 0.5rem;
}

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
