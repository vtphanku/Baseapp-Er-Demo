// Provides the SAPickList View. // @version 2.2.0_496_0a369eb_2025-06-11_11:50:40
<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAPickList from '@/components/standard/SAPickList.vue'
import Checkbox from 'primevue/checkbox'
import Card from 'primevue/card'
import Toast from 'primevue/toast'
import { toastError } from '@/composables/ToastHandlers.js'
import SATextarea from '@/components/standard/SATextarea.vue'

export default {
  // Name of the component.
  name: 'SAPickListView',

  /** Setup **/
  setup() {},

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
      pageTitle: 'SA PickList',
      code: '',
      selectedOnWhiteBackground: false,
      showSourceHeader: true,
      showSourceControls: false,
      showTargetHeader: true,
      showTargetControls: false,
      selectedItems: null,
      items: [
        // Available items
        [
          { id: 1, name: 'New York' },
          { id: 2, name: 'Los Angeles' },
          { id: 3, name: 'Chicago' },
          { id: 4, name: 'Houston' },
          { id: 5, name: 'Phoenix' }
        ],
        // Assigned items
        []
      ],
      withSecondaryColors: false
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
    Toast,
    Fluid,
    SAPickList,
    Checkbox,
    Card,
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
        codeString += `\n\t<template #content>`
        codeString += `\n\t\t<SAPickList `
      } else {
        // start with the input text component
        codeString = `<SAPickList `
      }
      let numTabsToUse = withCard ? 3 : 1
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:modelValue="enterModelValueHere"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:dataKey="id"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:hasWhiteBackground="${this.selectedOnWhiteBackground}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:showSourceHeader="${this.showSourceHeader}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:showSourceControls="${this.showSourceControls}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:showTargetHeader="${this.showTargetHeader}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:showTargetControls="${this.showTargetControls}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:withSecondaryColors="${this.withSecondaryColors}"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}:whatToShow="name"`
      codeString += `\n ${'\t'.repeat(numTabsToUse)}@update:modelValue="() => handleClick(${this.selectedOnWhiteBackground})">`
      if (this.showSourceHeader) {
        codeString += `\n\t\t<template #sourceheader>`
        codeString += `\n\t\t\tAvailable`
        codeString += `\n\t\t</template>`
      }
      if (this.showTargetHeader) {
        codeString += `\n\t\t<template #targetheader>`
        codeString += `\n\t\t\tAssigned`
        codeString += `\n\t\t</template>`
      }
      codeString += `\n\t\t<template #option="slotProps">`
      codeString += `\n\t\t\t{{ slotProps.item.name }}`
      codeString += `\n\t\t</template>`
      if (withCard) {
        codeString += `\n\t\t </SAPickList>`
        codeString += `\n\t</template>`
        codeString += `\n </Card>`
      } else {
        codeString += `\n </SAPickList>`
      }
      this.code = codeString
    },
    /**
     * Handles the click event for the primary button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @returns {void}
     */
    handleClick(isOnWhiteBackground = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.buildCode()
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
        this
          .toastError(`Please type in an input text or click on the clipboard icons to generate code for that
        inputtext.`)
        return
      }
      navigator.clipboard
        .writeText(this.code)
        .then(() => {
          console.log('Code copied to clipboard')
        })
        .catch((err) => {
          console.error('Error copying code: ', err)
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
        <h2>PickList component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="withSecondaryColors" class="mr-2"> With Secondary Colors? </label>
          <Checkbox v-model="withSecondaryColors" binary inputId="withSecondaryColors" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="showSourceControls" class="mr-2"> Show Source Controls? </label>
          <Checkbox v-model="showSourceControls" binary inputId="showSourceControls" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="showTargetControls" class="mr-2"> Show Target Controls? </label>
          <Checkbox v-model="showTargetControls" binary inputId="showTargetControls" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="showSourceHeader" class="mr-2"> Show Source Header? </label>
          <Checkbox v-model="showSourceHeader" binary inputId="showSourceHeader" />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <label for="showTargetHeader" class="mr-2"> Show Target Header? </label>
          <Checkbox v-model="showTargetHeader" binary inputId="showTargetHeader" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12 col-md-6">
            <SAPickList
              :model-value="items"
              data-key="id"
              :hasWhiteBackground="true"
              :show-source-header="showSourceHeader"
              :show-source-controls="showSourceControls"
              :show-target-header="showTargetHeader"
              :show-target-controls="showTargetControls"
              :with-secondary-colors="withSecondaryColors"
              whatToShow="name"
              @update:model-value="() => handleClick(true)"
            >
              <template #sourceheader>
                Available
              </template>
              <template #targetheader>
                Assigned
              </template>
              <template #option="slotProps">
                {{ slotProps.item.name + ' (' + slotProps.item.id + ')' }}
              </template>
            </SAPickList>
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-white-button"
          title="Copy on white background"
          @click="() => handleCopyToClipboard(true)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAPickList
              :model-value="items"
              data-key="id"
              :hasWhiteBackground="false"
              :show-source-header="showSourceHeader"
              :show-source-controls="showSourceControls"
              :show-target-header="showTargetHeader"
              :show-target-controls="showTargetControls"
              :with-secondary-colors="withSecondaryColors"
              whatToShow="name"
              @update:modelValue="() => handleClick(false)"
            >
              <template #sourceheader>
                Available
              </template>
              <template #targetheader>
                Assigned
              </template>
              <template #option="slotProps">
                {{ slotProps.item.id + ') ' + slotProps.item.name }}
              </template>
            </SAPickList>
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
            <SAPickList
              :model-value="items"
              data-key="id"
              :hasWhiteBackground="false"
              :show-source-header="showSourceHeader"
              :show-source-controls="showSourceControls"
              :show-target-header="showTargetHeader"
              :show-target-controls="showTargetControls"
              :with-secondary-colors="withSecondaryColors"
              whatToShow="name"
              @update:modelValue="() => handleClick(false)"
            >
              <template #sourceheader>
                Available
              </template>
              <template #targetheader>
                Assigned
              </template>
              <template #option="slotProps">
                {{ slotProps.item.name }}
              </template>
            </SAPickList>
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
    <div class="row mt-4">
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
