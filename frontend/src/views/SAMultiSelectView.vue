// Provides the SAMultiSelect (Dropdown) View. // @version 2.2.1_516_01680ec_2025-06-13_16:10:20

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAMultiSelect from '@/components/standard/SAMultiSelect.vue'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import useVuelidate from '@vuelidate/core'
import { requiredWithFieldName } from '@/composables/ValidationHelpers.js'

export default {
  // Name of the component.
  name: 'SASelectView',

  /** Setup **/
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return { v$: useVuelidate() }
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
    this.toastError = toastError.bind(this)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA MultiSelect (Dropdown) View',
      code: '',
      selectedOnWhiteBackground: false,
      fieldID: 'allCities_multiselect_',
      label: 'Please select a city',
      hasError: false,
      selectedCities1: [
        { name: 'New York', id: 'NY' },
        { name: 'Rome', id: 'RM' },
        { name: 'London', id: 'LDN' },
      ],
      selectedCities2: null,
      selectedCities3: null,
      displayAsChip: true,
      allCities: [
        { name: 'New York', id: 'NY' },
        { name: 'Rome', id: 'RM' },
        { name: 'London', id: 'LDN' },
        { name: 'Istanbul', id: 'IST' },
        { name: 'Paris', id: 'PRS' },
        { name: 'Tokyo', id: 'TKY' },
        { name: 'Berlin', id: 'BER' },
        { name: 'Madrid', id: 'MAD' },
        { name: 'Barcelona', id: 'BCN' },
        { name: 'Lisbon', id: 'LIS' },
        { name: 'Amsterdam', id: 'AMS' },
        { name: 'Brussels', id: 'BRU' },
        { name: 'Vienna', id: 'VIE' },
        { name: 'Zurich', id: 'ZUR' },
        { name: 'Copenhagen', id: 'CPH' }
      ],
      pcFilterOptionsForMultiSelect: {
        pcFilterContainer: {
          root: {
            style: 'display: none;'
          }
        },
        pcHeaderCheckbox: {
          root: {
            style: 'display: none;'
          }
        }
      }
    }
  },

  /* Props */
  props: {},

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SATextarea,
    SACheckbox,
    Toast,
    Fluid,
    SAMultiSelect,
    Card
  },
  // Configurations for Vuelidate.
  // @see https://vuelidate-next.netlify.app/guide.html#lazy-validations
  validationConfig: {
    $autoDirty: true
  },

  /**
   * Provides the validation rules for Vuelidate for the create user form.
   */
  validations() {
    // @see https://vuelidate-next.netlify.app/
    // Returning the validation rules for Vuelidate
    return {
      selectedCities1: {
        requiredWithFieldName: requiredWithFieldName("Selecting a city is required 1"),
      },
      selectedCities2: {
        requiredWithFieldName: requiredWithFieldName('Selecting a city is required 3')
      },
      selectedCities3: {
        requiredWithFieldName: requiredWithFieldName('Selecting a city is required 3')
      }
    }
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
      let codeString = ''
      // noinspection VueMissingComponentImportInspection
      if (withCard) {
        // start with the card component
        codeString = `<Card>`
        codeString += `\n\t <template #content>`
        codeString += `\n\t\t<SAMultiSelect `
      } else {
        // start with the input text component
        codeString = `<SAMultiSelect `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:options="enterOptionsHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}optionLabel="name"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:optionValue="val => val"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}label="enterTheQuestionLabelHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasError="false"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:display="${this.displayAsChip ? 'chip' : 'comma'}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}fieldID="enterFieldIDHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:pt="pcFilterOptionsForMultiSelect"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="enterModelValueHere = $event"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:isError="this.v$.enterModelValueHere.$reset()"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:validate="this.v$.enterModelValueHere.$touch()"`
      if (withCard) {
        codeString += `\n\t\t />`
        codeString += `\n\t </template>`
        codeString += `\n </Card>`
      } else {
        codeString += `\n />`
      }
      this.code = codeString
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
        this.selectedCities1 = event
      } else if (id === 2) {
        this.selectedCities2 = event
      } else if (id === 3) {
        this.selectedCities3 = event
      }
      this.selectedOnWhiteBackground = isOnWhiteBackground
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} whiteBackground - Indicates if the button is on a white background.
     * @param withCard {boolean} - Indicates if the button is inside a card.
     * @returns {void}
     */
    handleCopyToClipboard(whiteBackground = false, withCard = false) {
      this.selectedOnWhiteBackground = whiteBackground
      if (withCard) {
        this.buildCode(true)
      } else {
        this.buildCode()
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          console.log('Code copied to clipboard')
        })
        .catch((err) => {
          console.error('Error copying code: ', err)
        })
    },
    /**
     * Copies the code to the clipboard.
     * @returns {void}
     */
    copyCode() {
      if (!this.code) {
        this.toastError(`Please click on the clipboard icons to generate code for that dropdown.`)
        return
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          // console.log('Code copied to clipboard')
        })
        .catch(() => {
          // console.error('Error copying code: ', err)
        })
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>MultiSelect (dropdown) component</h2>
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
            @update:modelValue="hasError = $event"
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="displayAsChip"
            label="Display as chip?"
            :hasWhiteBackground="true"
            :binary="true"
            fieldID="displayAsChip"
            name="displayAsChip"
            @update:modelValue="displayAsChip = $event"
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAMultiSelect
              :model-value="selectedCities1"
              :label="this.label"
              :fieldID="this.fieldID + '1'"
              :hasError="hasError"
              :options="allCities"
              option-label="name"
              :optionValue="(val) => val"
              :hasWhiteBackground="true"
              :display="displayAsChip ? 'chip' : 'comma'"
	            :pt="pcFilterOptionsForMultiSelect"
              :showFilter="true"
              @update:modelValue="selectedCities1 = $event"
              @update:isError="this.v$.selectedCities1.$reset()"
              @update:validate="this.v$.selectedCities1.$touch()"
            />
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-white-button"
          title="Copy on white background"
          @click="() => handleCopyToClipboard(true, $event, 2)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6 col-lg-3">
            <SAMultiSelect
              :model-value="selectedCities2"
              :label="this.label"
              :fieldID="this.fieldID + '2'"
              :hasError="hasError"
              :options="allCities"
              option-label="name"
              :optionValue="(val) => val"
              :display="displayAsChip ? 'chip' : 'comma'"
	            :pt="pcFilterOptionsForMultiSelect"
              :showFilter="true"
              @update:modelValue="selectedCities2 = $event"
              @update:isError="this.v$.selectedCities2.$reset()"
              @update:validate="this.v$.selectedCities2.$touch()"
            />
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-dark-button"
          title="Copy on dark background"
          @click="() => handleCopyToClipboard(false)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col">
        <h3>Inside a Card component</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-12 position-relative pl-0 pr-0">
        <Card class="p-4">
          <template #content>
            <SAMultiSelect
              :model-value="selectedCities3"
              :label="this.label"
              :fieldID="this.fieldID + '3'"
              :hasError="hasError"
              :hasWhiteBackground="false"
              :options="allCities"
              option-label="name"
              :optionValue="(val) => val"
              :display="displayAsChip ? 'chip' : 'comma'"
	            :pt="pcFilterOptionsForMultiSelect"
              :showFilter="true"
              @update:modelValue="selectedCities3 = $event"
              @update:isError="this.v$.selectedCities3.$reset()"
              @update:validate="this.v$.selectedCities3.$touch()"
            />
          </template>
        </Card>
        <button
          class="copy-icon"
          id="copy-to-clipboard-card-button"
          title="Copy with card"
          @click="() => handleCopyToClipboard(false, true)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <h2>Usage</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12 pt-4 pb-4">
        <SATextarea
          :model-value="code"
          label="Code Output"
          fieldID="code_output"
          :hasWhiteBackground="true"
        />
      </div>
    </div>
    <div class="row">
      <div class="col">
        <button class="btn btn-secondary" type="button" id="copy-code-button" @click="copyCode">
          Copy Code
        </button>
      </div>
    </div>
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

.copy-icon {
  position: absolute;
  top: 0;
  right: 0;
  background: var(--secondary);
  border: none;
  cursor: pointer;
  font-size: 1.2rem;
  color: var(--vt-white);
}

/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
</style>
