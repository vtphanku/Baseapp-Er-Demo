// Provides a Paginator component. // * @version 2.4.0_807_efb0ea2_2025-12-15_16:06:57
<script>
import {getUID} from '@/composables/CI4Converters.js';
import Paginator from 'primevue/paginator';

/*
Usage:

<SAPaginator
	 fieldID=""
	 :totalRecords="40"
	 :rows="5"
	 :page-link-size="3"
	 :rows-per-page-options="[5, 10, 20]"
	 :has-white-background="false"
	 :template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput"
"/>
*/

export default {
  // Name of the component.
  name: 'SAPaginator',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theTemplateObj: {
        '576px': 'PrevPageLink PageLinks NextPageLink RowsPerPageDropdown JumpToPageInput',
        '768px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        '992px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput',
        default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown JumpToPageInput'
      },
      ptOptionsToUse: {
        pcJumpToPageInputText: {
          root: {
            style: {
              maxWidth: '64px',
              width: '64px'
            }
          }
        },
        pcRowPerPageDropdown: {
          root: {
            style: {
              minWidth: '80px',
              maxWidth: '120px',
              width: '80px',
              marginLeft: '0.5rem',
              marginRight: '0.5rem'
            }
          }
        }
      }
    };
  },

  /* Props */
  props: {
    /**
     * The props below are used for id and message only.
     */
    fieldID: {type: String, default: ''},
    hasWhiteBackground: {type: Boolean, default: false},
    /**
     * The following props come directly from the Paginator component in PrimeVue.
     */
    totalRecords: {type: Number, default: 0}, // Number of total records
    rows: {type: Number, default: 0}, // Data count to display per page
    first: {type: Number, default: 0}, // Zero-relative number of the first row to be displayed
    pageLinkSize: {type: Number, default: 5}, // Number of page links to display
    rowsPerPageOptions: {type: Array, default: null}, // Array of integer values for rows per page dropdown
    template: {type: [String, Object], default: ''}, // Template of the paginator
    currentPageReportTemplate: {type: String, default: '({currentPage} of {totalPages})'}, // Template for current page report
    alwaysShow: {type: Boolean, default: true}, // Show paginator even if there is only one page
    dt: {type: [String, Object], default: null}, // Scoped CSS variables
    pt: {type: Object, default: null}, // Pass-through options for DOM elements
    ptOptions: {type: Object, default: null}, // Configuration for pass-through options
    /**
     * The following props are for accessibility.
     */
    aria: {
      type: Object,
      default: () => ({
        pageLabel: 'Page {page}',
        firstPageLabel: 'First Page',
        lastPageLabel: 'Last Page',
        nextPageLabel: 'Next Page',
        prevPageLabel: 'Previous Page',
        rowsPerPageLabel: 'Rows per page',
        jumpToPageDropdownLabel: 'Jump to Page',
        jumpToPageInputLabel: 'Jump to Page Input'
      })
    }
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Paginator
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the paginator.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (this.maxWidth) classes += ' max_width';
      if (!this.hasWhiteBackground) {
        classes += ' dark';
      }
      return classes;
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <Paginator
    :class="this.getClasses()"
    :id="theFieldID"
    :total-records="totalRecords"
    :rows="rows"
    :first="first"
    :page-link-size="pageLinkSize"
    :template="template ? template : theTemplateObj"
    :rows-per-page-options="rowsPerPageOptions"
    :current-page-report-template="currentPageReportTemplate"
    :always-show="alwaysShow"
    :dt="dt"
    :pt="ptOptionsToUse"
    :pt-options="ptOptions"
    :aria="aria">
  </Paginator>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.white-background .p-paginator-page:not(.p-disabled):not(.p-highlight) {
  background: var(--vt-white);
  color: var(--vt-impactOrange-9s);
  border-color: var(--vt-impactOrange-9s);
}

/*noinspection CssUnusedSymbol*/
.dark-background .p-paginator-page:not(.p-disabled):not(.p-highlight) {
  background: transparent;
  color: #8dd0ff;
  border-color: var(--vt-white);
}
</style>
