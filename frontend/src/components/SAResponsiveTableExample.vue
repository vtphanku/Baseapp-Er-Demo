// Provides the SAResponsiveTable example component. // @version 2.3.1_683_0966aa2_2025-10-03_12:53:15

<script>
import PageTitleManager from '@/composables/PageTitleManager';
import SAButton from '@/components/standard/SAButton.vue';
import SADialog from '@/components/standard/SADialog.vue';

export default {
  // Name of the component.
  name: 'SAResponsiveTableExample',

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
  props: {
    showJumpToPageInput: {type: Boolean, default: false},
    collapseDetailsOnMobileView: {type: Boolean, default: false}
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SADialog,
    SAButton
  },

  /* Methods */
  methods: {
    /**
     * Wraps a link in an anchor tag if it contains a URL.
     * @param text {string} The text to check for a URL.
     * @returns {*} The text with the URL wrapped in an anchor tag if a URL is found, otherwise the original text.
     */
    wrapLink(text) {
      const urlRegex = /(https?:\/\/[^\s]+)/g;
      if (urlRegex.test(text)) {
        return text.replace(urlRegex, (url) => `<a href="${url}" target="_blank" rel="noopener">${url}</a>`);
      }
      return text;
    },
    /**
     * Gets the data text for mobile view.
     * @param item {Object} The item to get the data text for.
     * @returns {string} The data text for mobile view.
     */
    getDataTextForMobileView(item) {
      return 'Result #' + item.id + ': ' + item.group_name;
    },
    /**
     * Opens the dialog.
     * @param item {Object} The item to be displayed in the dialog.
     */
    openDialog(item) {
      if (!item['Dialog Content']) {
        this.dialogContent = 'No additional information available.';
      } else {
        const content = item['Dialog Content'];
        const lines = content.split('\n').filter((line) => line.trim() !== '');
        if (lines.length > 1) {
          this.dialogContent = `<ul style="list-style-type: disc; padding-left: 1.2em; line-height: 2;">
            ${lines.map((line) => `<li>${line}</li>`).join('')}
          </ul>`;
        } else {
          this.dialogContent = lines[0];
        }
      }
      this.showDialog = true;
    },
    /**
     * Closes the dialog.
     */
    closeDialog() {
      this.dialogContent = '';
      this.showDialog = false;
    },
    /**
     * Toggles the collapsed state of a row in the responsive table.
     * @param {number} rowId - The ID of the row to toggle.
     */
    toggleRow(rowId) {
      const index = this.collapsedRows.indexOf(rowId);
      if (index > -1) {
        this.collapsedRows.splice(index, 1);
      } else {
        this.collapsedRows.push(rowId);
      }
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <div class="table-wrapper">
    <table class="responsive-table">
      <thead>
        <tr>
          <th>Special Instructions</th>
          <th>Community Meeting 1</th>
          <th>Community Meeting 2</th>
          <th>College Sessions</th>
          <th>College Socials</th>
          <th>LLP Orientation</th>
        </tr>
      </thead>
      <tbody>
        <template v-if="collapseDetailsOnMobileView">
          <tr
            v-for="item in welcome_weeks_data_example"
            :key="item.id">
            <td
              colspan="6"
              style="padding: 0; border: none">
              <div
                class="collapsible-header"
                @click="toggleRow(item.id)"
                style="cursor: pointer; background: #eee; padding: 1rem; font-weight: bold; border-radius: 0.5rem">
                {{ getDataTextForMobileView(item) }}
                <span style="float: right">{{ collapsedRows.includes(item.id) ? '▲' : '▼' }}</span>
              </div>
              <div
                v-if="collapsedRows.includes(item.id)"
                class="collapsible-details"
                style="background: #fff; border: 1px solid #ddd; border-top: none; padding: 1rem">
                <table style="width: 100%">
                  <tbody>
                    <tr>
                      <td data-label="Special Instructions">
                        <span v-html="wrapLink(item['Special Instructions'])"></span>
                      </td>
                      <td data-label="Community Meeting 1">
                        <span v-html="wrapLink(item['Community Meeting 1'])"></span>
                      </td>
                      <td data-label="Community Meeting 2">
                        <span v-html="wrapLink(item['Community Meeting 2'])"></span>
                      </td>
                      <td data-label="College Sessions">
                        <span v-html="wrapLink(item['College Sessions'])"></span>
                      </td>
                      <td data-label="College Socials">
                        <span v-html="wrapLink(item['College Socials'])"></span>
                        <button
                          v-if="item.is_dialog_needed"
                          id="dialog_button"
                          class="btn btn-secondary d-block mt-2 text-nowrap"
                          style="font-size: inherit"
                          @click.stop="openDialog(item)">
                          <i class="pi pi-info-circle mr-2"></i> More info
                        </button>
                      </td>
                      <td data-label="LLP Orientation">
                        <span v-html="wrapLink(item['LLP Orientation'])"></span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </td>
          </tr>
        </template>
        <template v-else>
          <tr
            v-for="item in welcome_weeks_data_example"
            :key="item.id"
            :data-id="getDataTextForMobileView(item)">
            <td data-label="Special Instructions">
              <span v-html="wrapLink(item['Special Instructions'])"></span>
            </td>
            <td data-label="Community Meeting 1">
              <span v-html="wrapLink(item['Community Meeting 1'])"></span>
            </td>
            <td data-label="Community Meeting 2">
              <span v-html="wrapLink(item['Community Meeting 2'])"></span>
            </td>
            <td data-label="College Sessions">
              <span v-html="wrapLink(item['College Sessions'])"></span>
            </td>
            <td data-label="College Socials">
              <span v-html="wrapLink(item['College Socials'])"></span>
              <button
                v-if="item.is_dialog_needed"
                id="dialog_button"
                class="btn btn-secondary d-block mt-2 text-nowrap"
                style="font-size: inherit"
                @click="openDialog(item)">
                <i class="pi pi-info-circle mr-2"></i> More info
              </button>
            </td>
            <td data-label="LLP Orientation">
              <span v-html="wrapLink(item['LLP Orientation'])"></span>
            </td>
          </tr>
        </template>
      </tbody>
    </table>
  </div>
  <SADialog
    :visible="showDialog"
    fieldID="example_dialog_1"
    :breakpoints="dialogBreakpoints"
    header="Additional Information"
    :modal="true">
    <div class="container-fluid text-white p-4">
      <div
        v-if="dialogContent"
        v-html="dialogContent"></div>
      <div v-else>No additional information available.</div>
    </div>
    <template #footer>
      <SAButton
        label="Close"
        buttonType="button"
        severity="secondary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        :onClick="closeDialog"
        ariaLabel="Close"
        custom-style="width: 150px;" />
    </template>
  </SADialog>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.table-wrapper {
  overflow-x: auto;
}

/* Table base styles */
.responsive-table {
  width: 100%;
  border-collapse: collapse;
}

.responsive-table th {
  /*noinspection CssUnresolvedCustomProperty*/
  background-color: var(--vt-maroon);
  color: #fff;
  border-top: 1px solid #000;
}

.responsive-table th,
.responsive-table td {
  padding: 1.2rem 1.5rem;
  text-align: left;
  border-bottom: 1px solid #000;
  border-right: 1px solid #000;
}

.responsive-table tbody tr td {
  vertical-align: top;
}

.responsive-table tr td {
  hyphens: none;
}

.responsive-table thead tr th:nth-child(1),
.responsive-table tbody tr td:nth-child(1) {
  border-left: 1px solid #000;
}

.responsive-table thead {
  background-color: #f4f4f4;
}

/* Responsive styles */
@container (width < 768px) {
  .responsive-table thead {
    display: none;
  }

  .responsive-table,
  .responsive-table tbody,
  .responsive-table tr,
  .responsive-table td {
    display: block;
    width: 100%;
  }

  .responsive-table tr {
    margin-bottom: 1.5rem;
    border: 1px solid #ddd;
    border-radius: 0.5rem;
    padding: 0;
    background-color: #fff;
  }

  .responsive-table tr::before {
    content: attr(data-id);
    font-weight: bolder;
    font-size: 1.5rem;
    display: block;
    margin-left: 1rem;
    /*noinspection CssUnresolvedCustomProperty*/
    color: var(--vt-maroon);
  }

  .responsive-table td {
    padding: 1rem;
    text-align: left;
    position: relative;
    border: none;
    border-bottom: 1px solid #000;
    line-height: 1.5;
  }

  .responsive-table td::before {
    content: attr(data-label);
    font-weight: bold;
    display: block;
    margin-bottom: 0.5rem;
    color: #333;
  }

  .responsive-table td:last-child {
    border-bottom: none;
  }

  .responsive-table thead tr th:nth-child(1),
  .responsive-table tbody tr td:nth-child(1) {
    border-left: none;
  }
}
</style>
