// Provides the SAForm View. // @version 2.3.1_653_c1685cc_2025-08-26_10:33:55

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import Toast from 'primevue/toast';
import {toastError} from '@/composables/ToastHandlers.js';
import SAForm from '@/components/standard/SAForm.vue';
import BackgroundContainer from '@/components/BackgroundContainer.vue';

export default {
  // Name of the component.
  name: 'SAFormView',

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
      pageTitle: 'SA Form View',
      fieldID: 'first_name',
      label: 'Please enter your first name',
      inputType: 'text'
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
    SAForm,
    Toast,
    Fluid
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /**
     * Generates the code for the button component to display in the textarea.
     * @param {boolean} withCard - Indicates if the button is inside a card.
     * @returns {void}
     */
    buildCode(withCard = false) {
      let codeString = '';
      // noinspection VueMissingComponentImportInspection
      if (withCard) {
        // start with the card component
        codeString = `<Card>`;
        codeString += `\n\t <template #content>`;
        codeString += `\n\t\t<SAForm `;
      } else {
        // start with the input text component
        codeString = `<SAForm `;
      }
      let numTabsToUse = withCard ? 3 : 1;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:label="${this.label}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:fieldID="${this.fieldID}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:type="${this.inputType}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="${this.hasError}"`;
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`;
      if (withCard) {
        codeString += `\n\t\t />`;
        codeString += `\n\t </template>`;
        codeString += `\n </Card>`;
      } else {
        codeString += `\n />`;
      }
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
     * @param withCard {boolean} - Indicates if the button is inside a card.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false, withCard = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground;
      if (withCard) {
        this.buildCode(true);
      } else {
        this.buildCode();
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
  <Fluid class="class-red">
    <div class="row">
      <div class="col-12 mt-2">
        <h2>SA Form component</h2>
      </div>
    </div>
    <BackgroundContainer
      :hasWhiteBackground="true"
      innerContainerClasses="col-12 col-lg-4"
      @click="handleCopyToClipboard(true)">
      <SAForm
        :label="this.label"
        :fieldID="this.fieldID + '0'"
        :type="this.inputType"
        @update:modelValue="() => handleClick(true)" />
    </BackgroundContainer>
  </Fluid>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
