// Provides the view for the SAUSStatesSelect (Dropdown) for selecting a US State. // @version 2.3.1_794_8a35bde_2025-12-04_09:37:32
2.3.1_629_823ea2d_2025-08-21_11:05:12 2.3.0_586_ab867d7_2025-08-08_16:44:34 2.3.0_581_58436e3_2025-08-08_15:17:01
2.2.2_571_7eb7797_2025-08-07_14:26:34

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SAUSStateSelect from '@/components/standard/SAUSStateSelect.vue';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import CodeOutputSection from '@/components/CodeOutputSection.vue';
import BackgroundContainer from '@/components/BackgroundContainer.vue';

export default {
  // Name of the component.
  name: 'SAUSStateSelectView',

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
      pageTitle: 'SA US State Select (Dropdown)',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'us_state_select',
      label: 'Please select a state',
      hasError: false,
      floatTheLabel: true,
      showHelpText: false,
      helpText:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
      selectedState1: null,
      selectedState2: null,
      showLabel: true,
      showClear: true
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
    SAUSStateSelect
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
      codeString = `<SAUSStateSelect `;
      let numTabsToUse = 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterTheQuestionLabelHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:floatTheLabel="${this.floatTheLabel}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="false"`;
      if (this.showHelpText) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}:helpText="${this.helpText}"`;
      }
      if (this.showClear) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}:showClear="true"`;
      }
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`;
      if (this.showLabel) {
        codeString += `\n ${'\t'.repeat(numTabsToUse)}:showLabel="${this.showLabel}"`;
      }
      codeString += `\n />`;
      this.code = codeString;
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @param {Event} event - The click event.
     * @param {number} id - The ID used to distinguish the 3 buttons as 1, 2, 3.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false, event, id) {
      if (id === 1) {
        this.selectedState1 = event;
      } else if (id === 2) {
        this.selectedState2 = event;
      }
      this.selectedOnWhiteBackground = isOnWhiteBackground;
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
          //console.log('Code copied to clipboard')
        })
        .catch(() => {
          //console.error('Error copying code: ', err)
        });
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for SAUSStateSelect component.`);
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
        <h2>US State Select (Dropdown) component</h2>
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
            :modelValue="showLabel"
            label="Show Label?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showLabel"
            name="showLabel"
            @update:modelValue="showLabel = $event" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showClear"
            label="Show Clear?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="showClear"
            name="showClear"
            @update:modelValue="showClear = $event" />
        </div>
      </div>
    </div>
    <BackgroundContainer
      :hasWhiteBackground="true"
      @click="handleCopyToClipboard(true)">
      <SAUSStateSelect
        :modelValue="selectedState1"
        :label="this.label"
        :fieldID="this.fieldID + '1'"
        :hasWhiteBackground="true"
        :floatTheLabel="floatTheLabel"
        :helpText="showHelpText ? this.helpText : ''"
        :hasError="hasError"
        :showLabel="showLabel"
        :showClear="showClear"
        @update:modelValue="() => handleClick(true, $event, 1)" />
    </BackgroundContainer>
    <BackgroundContainer
      :hasWhiteBackground="false"
      @click="handleCopyToClipboard(false)">
      <SAUSStateSelect
        :modelValue="selectedState2"
        :label="this.label"
        :fieldID="this.fieldID + '2'"
        :hasWhiteBackground="false"
        :floatTheLabel="floatTheLabel"
        :helpText="showHelpText ? this.helpText : ''"
        :hasError="hasError"
        :showLabel="showLabel"
        :showClear="showClear"
        @update:modelValue="() => handleClick(false, $event, 2)" />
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
