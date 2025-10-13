// Provides the SAResponsiveTable View. // @version 2.3.1_683_0966aa2_2025-10-03_12:53:15

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import Fluid from 'primevue/fluid';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import {toastError} from '@/composables/ToastHandlers.js';
import CopyToClipBoardIconButton from '@/components/CopyToClipBoardIconButton.vue';
import CodeOutputSection from '@/components/CodeOutputSection.vue';
import Splitter from 'primevue/splitter';
import SplitterPanel from 'primevue/splitterpanel';
import ScrollPanel from 'primevue/scrollpanel';
import SAResponsiveTableExample from '@/components/SAResponsiveTableExample.vue';

export default {
  // Name of the component.
  name: 'SAResponsiveTableView',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'SA DateTable View',
      code: '',
      selectedOnWhiteBackground: false,
      showJumpToPageInput: false,
      collapseDetailsOnMobileView: false,
      paginatorTemplate: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
        '768px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        '992px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
      },
      paginatorTemplateWithJumpToPageInput: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown JumpToPageInput',
        '768px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        '992px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput'
      },
      welcome_weeks_data_example: [
        {
          id: 1,
          'Special Instructions': 'Check your email for your Marching Virginian training schedule.',
          'Community Meeting 1':
            'Wednesday, August 20th, 6:30pm - 8pm. Check your move in badge or ask your SL for the location!',
          'Community Meeting 2':
            'Thursday, August 21st, 5pm - 6:30pm. Check your move in badge or ask your SL for the location!',
          'College Sessions': 'Friday, August 22nd, 9am - 12pm, Burruss Auditorium',
          'College Socials':
            'Friday, August 22nd, at Goodwin Hall Lawn. Please arrive based on the instructions provided in the instructions below.',
          'LLP Orientation': 'https://llp.vt.edu/welcome.html',
          group_name: 'Marching Virginians',
          is_dialog_needed: true,
          'Dialog Content':
            '2:00 PM - Last Name A-L (not participating in Engineering Peer Mentoring or Engineering LLPs)\r\n\r\n2:30 PM - Last Name M-Z (not participating in Engineering Peer Mentoring or Engineering LLPs)\r\n\r\n3:00 PM – Engineering Peer Mentoring Students (regardless of last name)\r\n\r\n3:30 PM – Engineering Living Learning Community Students (regardless of last name)'
        },
        {
          id: 2,
          'Special Instructions':
            'Follow instructions from Cranwell to find your Orientation and Welcome Dinner dates.',
          'Community Meeting 1':
            'Wednesday, August 20th, 6:30pm - 8pm. Check your move in badge or ask your SL for the location!',
          'Community Meeting 2':
            'Thursday, August 21st, 5pm - 6:30pm. Check your move in badge or ask your SL for the location!',
          'College Sessions': 'Thursday, August 21st, 9am - 12pm, Burruss Auditorium',
          'College Socials':
            'Friday, August 22nd, at Goodwin Hall Lawn. Please arrive based on the instructions provided in the instructions below.',
          'LLP Orientation': 'https://llp.vt.edu/welcome.html',
          group_name: 'International Student',
          is_dialog_needed: true,
          'Dialog Content':
            '2:00 PM - Last Name A-L (not participating in Engineering Peer Mentoring or Engineering LLPs)\r\n\r\n2:30 PM - Last Name M-Z (not participating in Engineering Peer Mentoring or Engineering LLPs)\r\n\r\n3:00 PM – Engineering Peer Mentoring Students (regardless of last name)\r\n\r\n3:30 PM – Engineering Living Learning Community Students (regardless of last name)'
        }
      ],
      showDialog: false,
      dialogContent: '',
      // Denotes the dialog breakpoints.
      dialogBreakpoints: {
        '7680px': '50vw',
        '1920px': '75vw',
        '768px': '95vw'
      },
      collapsedRows: []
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
    SAResponsiveTableExample,
    CodeOutputSection,
    CopyToClipBoardIconButton,
    Fluid,
    SACheckbox,
    Splitter,
    SplitterPanel,
    ScrollPanel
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
      codeString += `\ndata() {`;
      codeString += `\n  return {`;
      if (!this.showJumpToPageInput) {
        codeString += `\npaginatorTemplate: {
          '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown',
          '768px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
          '992px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
          default:
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown'
        }`;
      } else {
        codeString += `\npaginatorTemplate: {
          '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown JumpToPageInput',
          '768px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
          '992px':
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
          default:
            'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput'
        }`;
      }
      codeString += `
        pcPaginatorOptions: {
          pcPaginator: {
            root: {
              style:
                'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
            },
            firstIcon: {
              style: 'background: color: var(--vt-white); outline-color: var(--vt-white);'
            },
            lastIcon: {
              style: 'background: color: var(--vt-white); outline-color: var(--vt-white);'
            }
          },
          pageButton: {
            root: {
              style:
                'background: var(--p-card-background); color: var(--vt-white); outline-color: var(--vt-white);'
            }
          }
        },
      `;
      codeString += `\n  }`;
      // noinspection VueMissingComponentImportInspection
      codeString += `\n<DataTable
      :value="users"
      v-model:filters="filters"
      v-model:selection="selectedUser"
      :paginator="true"
      :rowsPerPageOptions="[5, 10, 20]"`;

      codeString += `\n\t:paginatorTemplate="{ ...paginatorTemplate }"`;

      // noinspection VueMissingComponentImportInspection,VueUnrecognizedSlot
      codeString += `
      data-key="id"
      selection-mode="single"
      :rows="10"
      :row-hover="true"
      :pt="pcPaginatorOptions"
    >
      <template #header>
        <div class="row d-flex justify-content-between align-items-center">
          <div class="col-12 col-md-6 d-flex justify-content-start">
            <SAButton
              :modelValue="showDialog"
              :loading="loading"
              label="Open Dialog"
              fieldID="open_dialog_button"
              buttonType="button"
              severity="secondary"
              icon="pi pi-plus"
              icon-pos="left"
              @click="openTheDialog"
              custom-style="max-width: 200px"
            />
          </div>
          <div class="col-12 col-md-6 mt-4 mt-md-0">
            <SAIconField
              v-model="filters['global'].value"
              placeholder="Keyword Search"
              label="Keyword Search"
              fieldID="datatable_search_field_1"
              :hasWhiteBackground="false"
              :maxWidth="true"
            />
          </div>
        </div>
      </template>
      <template #empty> No users found.</template>
      <Column field="id" header="ID" :sortable="true"></Column>
      <Column field="name" header="Name" :sortable="true"></Column>
      <Column field="email" header="Email" :sortable="true"></Column>
      <Column field="status" header="Status" :sortable="true"></Column>
    </DataTable>`;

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
        this.toastError(`Please click on the clipboard icons to generate code for the DataTable.`);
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
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <Fluid>
    <div class="row">
      <div class="col-12 mt-2">
        <h2>An Alternate implementation of the Responsive DateTable component</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <p>
          This example is adopted from the Welcome Weeks project showcasing one of the responsive table implementations.
          An option to collapse details on mobile view is also provided.
        </p>
      </div>
    </div>
    <div class="row mt-4">
      <div
        class="col-12 d-flex flex-row flex-wrap justify-content-start"
        style="gap: 1rem">
        <div class="d-flex custom-width">
          <SACheckbox
            :modelValue="showJumpToPageInput"
            :hasError="false"
            label="Show Jump To Page Input"
            :hasWhiteBackground="true"
            errorMessage=""
            :binary="true"
            fieldID="showJumpToPageInput"
            name="showJumpToPageInput"
            label-position="left"
            @update:modelValue="showJumpToPageInput = $event" />
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12 white-background p-4 position-relative">
        <SAResponsiveTableExample
          :collapseDetailsOnMobileView="false"
          :showJumpToPageInput="showJumpToPageInput" />
        <CopyToClipBoardIconButton
          fieldID="copy-to-clipboard-white-button"
          :hasWhiteBackground="true"
          @click="handleCopyToClipboard(true)" />
      </div>
      <div class="row mt-4 mb-4">
        <div class="col-12">
          <h3>Using Splitter Component to showcase mobile view below</h3>
        </div>
      </div>
      <div class="col-12 white-background p-4 position-relative">
        <div class="row mt-4 mb-4">
          <div class="col-12">
            <Splitter
              :size="25"
              :minSize="10">
              <SplitterPanel class="flex items-center justify-center">
                <ScrollPanel style="height: 800px">
                  <SAResponsiveTableExample
                    :collapseDetailsOnMobileView="collapseDetailsOnMobileView"
                    :showJumpToPageInput="showJumpToPageInput" />
                </ScrollPanel>
              </SplitterPanel>
              <SplitterPanel class="flex items-center justify-center">
                <div class="row">
                  <div class="col-12 mb-4">
                    <h3>Resize the panel to see the responsive behavior</h3>
                    <p>
                      On smaller screens, the table will adapt to a more mobile-friendly layout, ensuring that all
                      information remains accessible and easy to read.
                    </p>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12">
                    <SACheckbox
                      :modelValue="collapseDetailsOnMobileView"
                      :hasError="false"
                      label="Collapse Details On Mobile View"
                      :hasWhiteBackground="true"
                      errorMessage=""
                      :binary="true"
                      fieldID="collapseDetailsOnMobileView"
                      name="collapseDetailsOnMobileView"
                      label-position="left"
                      @update:modelValue="collapseDetailsOnMobileView = $event" />
                  </div>
                </div>
              </SplitterPanel>
            </Splitter>
          </div>
        </div>
      </div>
      <CopyToClipBoardIconButton
        fieldID="copy-to-clipboard-white-button"
        :hasWhiteBackground="true"
        @click="handleCopyToClipboard(true)" />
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
.custom-width {
  width: fit-content;
  padding: 0.5rem;
}
/*noinspection CssUnusedSymbol*/
.p-floatlabel:has(.p-textarea:focus) label {
  top: -1.5em !important;
}
/*noinspection CssUnusedSymbol*/
.p-splitterpanel {
  container-type: inline-size;
}
</style>
