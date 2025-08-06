// Provides the SAPaginator View. // @version 2.2.2_566_13f8c8c_2025-08-06_16:49:12

<script>
import PageTitleManager from '@/composables/PageTitleManager'
import Fluid from 'primevue/fluid'
import SAPaginator from '@/components/standard/SAPaginator.vue'
import SACheckbox from '@/components/standard/SACheckbox.vue'
import SATextarea from '@/components/standard/SATextarea.vue'
import SAButton from '@/components/standard/SAButton.vue'

export default {
  // Name of the component.
  name: 'SAPaginatorView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle)
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA Paginator View',
      code: '',
      fieldID: 'sa_paginator',
      selectedOnWhiteBackground: false,
      theTemplate: '',
      useResponsiveMode: false,
      showFirstPageButton: true,
      showPrevPageButton: true,
      showPageLinks: true,
      showNextPageButton: true,
      showLastPageButton: true,
      showRowsPerPageDropdown: true,
      showJumpToInput: true,
      pageLinkSize: 3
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
    SAButton,
    SATextarea,
    SACheckbox,
    SAPaginator,
    Fluid
  },

  /* Methods */
  methods: {
    /**
     * Builds the template for the Paginator component.
     */
    buildTemplate() {
      // fill 7 spots in the array with 'x' as a placeholder
      const templateArray = Array(7).fill('x', 0)
      // `FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput`
      if (this.showFirstPageButton) {
        templateArray[0] = 'FirstPageLink'
      }
      if (this.showPrevPageButton) {
        templateArray[1] = 'PrevPageLink'
      }
      if (this.showPageLinks) {
        templateArray[2] = 'PageLinks'
      }
      if (this.showNextPageButton) {
        templateArray[3] = 'NextPageLink'
      }
      if (this.showLastPageButton) {
        templateArray[4] = 'LastPageLink'
      }
      if (this.showRowsPerPageDropdown) {
        templateArray[5] = 'RowsPerPageDropdown'
      }
      if (this.showJumpToInput) {
        templateArray[6] = 'JumpToPageInput'
      }
      // filter out the 'x' placeholders and join the array into a string
      this.theTemplate = templateArray.filter((item) => item !== 'x').join(' ')
    },
    /**
     * Generates the code for the button component to display in the textarea.
     * @returns {void}
     */
    buildCode() {
      this.buildTemplate()
      let tempCode = ``
      tempCode = `<SAPaginator `
      tempCode += `\n\t fieldID=""`
      tempCode += `\n\t :totalRecords="40"`
      tempCode += `\n\t :rows="5"`
      tempCode += `\n\t :page-link-size="3"`
      tempCode += `\n\t :rows-per-page-options="[5, 10, 20]"`
      tempCode += `\n\t :has-white-background="${this.selectedOnWhiteBackground}"`
      if (!this.useResponsiveMode) {
        tempCode += `\n\t :template="${this.theTemplate}"`
      }
      tempCode += `\n />`
      this.code = tempCode
    },
    /**
     * Handles the click event for the copy button.
     * @param {boolean} isOnWhiteBackground - Indicates if the button is on a white background.
     * @param {boolean} responsive - Indicates if the button is in responsive mode.
     * @returns {void}
     */
    handleCopyToClipboard(isOnWhiteBackground = false, responsive = false) {
      this.selectedOnWhiteBackground = isOnWhiteBackground
      this.useResponsiveMode = responsive
      this.buildCode()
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
        <h2>Paginator component</h2>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="showFirstPageButton"
            :hasError="false"
            label="Show First Page Button?"
            :hasWhiteBackground="true"
            :errorMessage="''"
            :binary="true"
            fieldID="showFirstPageButton"
            name="showFirstPageButton"
            @update:modelValue="
              (value) => {
                showFirstPageButton = value
                buildCode()
              }
            "
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="showPrevPageButton"
            :hasError="false"
            label="Show Previous Page Button?"
            :hasWhiteBackground="true"
            :errorMessage="''"
            :binary="true"
            fieldID="showPrevPageButton"
            name="showPrevPageButton"
            @update:modelValue="
              (value) => {
                showPrevPageButton = value
                buildCode()
              }
            "
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="showPageLinks"
            :hasError="false"
            label="Show Page Links?"
            :hasWhiteBackground="true"
            :errorMessage="''"
            :binary="true"
            fieldID="showPageLinks"
            name="showPageLinks"
            @update:modelValue="
              (value) => {
                showPageLinks = value
                buildCode()
              }
            "
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="showNextPageButton"
            :hasError="false"
            label="Show Next Page Button?"
            :hasWhiteBackground="true"
            :errorMessage="''"
            :binary="true"
            fieldID="showNextPageButton"
            name="showNextPageButton"
            @update:modelValue="
              (value) => {
                showNextPageButton = value
                buildCode()
              }
            "
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="showLastPageButton"
            :hasError="false"
            label="Show Last Page Button?"
            :hasWhiteBackground="true"
            :errorMessage="''"
            :binary="true"
            fieldID="showLastPageButton"
            name="showLastPageButton"
            @update:modelValue="
              (value) => {
                showLastPageButton = value
                buildCode()
              }
            "
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="showRowsPerPageDropdown"
            :hasError="false"
            label="Show Rows Per Page Dropdown?"
            :hasWhiteBackground="true"
            :errorMessage="''"
            :binary="true"
            fieldID="showRowsPerPageDropdown"
            name="showRowsPerPageDropdown"
            @update:modelValue="
              (value) => {
                showRowsPerPageDropdown = value
                buildCode()
              }
            "
          />
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex custom-width">
          <SACheckbox
            :model-value="showJumpToInput"
            :hasError="false"
            label="Show Jump to Page Input?"
            :hasWhiteBackground="true"
            :errorMessage="''"
            :binary="true"
            fieldID="showJumpToInput"
            name="showJumpToInput"
            @update:modelValue="
              (value) => {
                showJumpToInput = value
                buildCode()
              }
            "
          />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAPaginator
              fieldID="paginator1"
              :totalRecords="40"
              :rows="5"
              :page-link-size="3"
              :rows-per-page-options="[5, 10, 20]"
              :has-white-background="true"
              :template="this.theTemplate"
            />
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-white-button"
          title="Copy on white background"
          @click="() => handleCopyToClipboard(true, false)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAPaginator
              fieldID="paginator2"
              :totalRecords="40"
              :rows="5"
              :page-link-size="3"
              :rows-per-page-options="[5, 10, 20]"
              :has-white-background="false"
              :template="this.theTemplate"
            />
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-dark-button"
          title="Copy on dark background"
          @click="() => handleCopyToClipboard(false, false)"
        >
          <i class="pi pi-clipboard"></i>
        </button>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 mt-4">
        <h2>Copy the following one for responsive mode</h2>
      </div>
      <div class="col-12">
        <p>Simply omit the 'template' property for responsive mode</p>
      </div>
    </div>
    <div class="row">
      <div class="col-12 dark-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <SAPaginator
              fieldID="paginator3"
              :totalRecords="40"
              :rows="5"
              :page-link-size="3"
              :rows-per-page-options="[5, 10, 20]"
              :has-white-background="false"
            />
          </div>
        </div>
        <button
          class="copy-icon"
          id="copy-to-clipboard-dark-button"
          title="Copy on dark background"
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
        <SAButton
          label="Copy code"
          fieldID="copy-code-button"
          buttonType="button"
          severity="secondary"
          :fullWidth="false"
          :hasWhiteBackground="true"
          @click="copyCode"
        />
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
</style>
