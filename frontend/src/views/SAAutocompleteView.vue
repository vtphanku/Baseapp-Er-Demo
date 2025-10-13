// Provides the SASelect (Dropdown) View. // @version 2.3.1_687_97b8c7a_2025-10-13_16:07:25

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SASelect from '@/components/standard/SASelect.vue';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import CodeOutputSection from '@/components/CodeOutputSection.vue';
import BackgroundContainer from '@/components/BackgroundContainer.vue';
import SAAutoComplete from '@/components/standard/SAAutoComplete.vue';

export default {
  // Name of the component.
  name: 'SASelectView',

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
      pageTitle: 'SA Select (Dropdown) View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'selected_city_',
      label: 'Please select a city',
      hasError: false,
      floatTheLabel: true,
      showHelpText: false,
      allowMultipleSelections: false,
      helpText:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
      selectedCity1: null,
      selectedCity2: null,
      cities: [
        {name: 'New York', id: 'NY'},
        {name: 'Rome', id: 'RM'},
        {name: 'London', id: 'LDN'},
        {name: 'Istanbul', id: 'IST'},
        {name: 'Paris', id: 'PRS'}
      ],
      showLabel: true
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
    SAAutoComplete,
    BackgroundContainer,
    CodeOutputSection,
    SACheckbox,
    Toast,
    Fluid,
    SASelect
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
      codeString = `<SASelect `;
      let numTabsToUse = 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:options="enterOptionsHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionLabel="name"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionValue="id"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterTheQuestionLabelHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:floatTheLabel="${this.floatTheLabel}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="false"`;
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
        this.selectedCity1 = event;
      } else if (id === 2) {
        this.selectedCity2 = event;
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
        this.toastError(`Please click on the clipboard icons to generate code for that dropdown.`);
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
     * Event handler for the complete event of the AutoComplete component.
     * @param {Object} event - The event object containing the query.
     */
    onComplete(event) {
      const query = event.query.toLowerCase();
      // Simulate a delay to mimic an API call
      setTimeout(() => {
        this.cities = [
          {name: 'New York', id: 'NY'},
          {name: 'Rome', id: 'RM'},
          {name: 'London', id: 'LDN'},
          {name: 'Istanbul', id: 'IST'},
          {name: 'Paris', id: 'PRS'}
        ].filter((city) => city.name.toLowerCase().includes(query));
      }, 250);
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
        <h2>AutoComplete component</h2>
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
              :modelValue="allowMultipleSelections"
              label="Allow multiple selections?"
              :hasWhiteBackground="true"
              :binary="true"
              fieldID="allowMultipleSelections"
              name="allowMultipleSelections"
              @update:modelValue="allowMultipleSelections = $event" />
        </div>
      </div>
    </div>
    <BackgroundContainer
      :hasWhiteBackground="true"
      innerContainerClasses="col-12 col-md-6"
      @click="handleCopyToClipboard(true)">
      <SAAutoComplete
        :modelValue="selectedCity1"
        :hasWhiteBackground="true"
        :label="this.label"
        :multipleSelection="allowMultipleSelections"
        :dropdown="true"
        :fieldID="this.fieldID + '1'"
        :hasError="hasError"
        :suggestions="cities"
        :helpText="showHelpText ? this.helpText : ''"
        :floatTheLabel="floatTheLabel"
        :showLabel="showLabel"
        optionLabel="name"
        @complete="onComplete"
        @update:modelValue="(e) => console.log(e)" />
    </BackgroundContainer>
    <BackgroundContainer
      :hasWhiteBackground="false"
      innerContainerClasses="col-12 col-md-6"
      @click="handleCopyToClipboard(false)">
      <SAAutoComplete
        :modelValue="selectedCity1"
        :hasWhiteBackground="false"
        :label="this.label"
        :multipleSelection="allowMultipleSelections"
        :dropdown="true"
        :fieldID="this.fieldID + '2'"
        :hasError="hasError"
        :suggestions="cities"
        :helpText="showHelpText ? this.helpText : ''"
        :floatTheLabel="floatTheLabel"
        :showLabel="showLabel"
        optionLabel="name"
        @complete="onComplete"
        @update:modelValue="(e) => console.log(e)" />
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
