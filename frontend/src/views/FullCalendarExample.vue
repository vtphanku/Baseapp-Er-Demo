// Provides an example of using full calendar. // @version 2.3.1_642_f5fd58e_2025-08-25_16:08:35

<script>
// Note: The Primevue uses full calendar to display calendars.
import '@fullcalendar/core';
// @see https://fullcalendar.io/docs/vue
import FullCalendar from '@fullcalendar/vue3';
// @see https://fullcalendar.io/docs/plugin-index
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';
import momentPlugin from '@fullcalendar/moment';

// @see https://momentjs.com/
import moment from 'moment';

import SATextarea from '@/components/standard/SATextarea.vue';
import SADialog from '@/components/standard/SADialog.vue';
import Popover from 'primevue/popover';
import Divider from 'primevue/divider';
import SAButton from '@/components/standard/SAButton.vue';
import Toast from 'primevue/toast';
import ConfirmPopup from 'primevue/confirmpopup';

import SALoadingOverlay from '@/components/SALoadingOverlay.vue';
import {formatCI4Timestamps} from '@/composables/CI4Converters';

import CalendarEventsService from '@/services/CalendarEventsService';
import CalendarEventForm from '@/components/CalendarEventForm.vue';

// Importing the app state.
import {AppState} from '@/state/AppState';
import PageTitleManager from '@/composables/PageTitleManager';
import {toastError, toastSuccess} from '@/composables/ToastHandlers.js';

export default {
  // Name of the component.
  // Note: A cyclic reference will occur if this component is named the same as another
  // component used in this component.
  name: 'FullCalendarExample',

  // Registering the other components used in this component.
  components: {
    SALoadingOverlay,
    FullCalendar,
    SADialog,
    SATextarea,
    Popover,
    CalendarEventForm,
    Divider,
    SAButton,
    ConfirmPopup,
    Toast
  },

  // Registers any Vue directives needed.
  // @see https://vuejs.org/guide/reusability/custom-directives.html
  directives: {},

  /**
   * Called automatically when the Vue component is setting up.
   * @see https://vuejs.org/api/composition-api-setup.html
   */
  setup() {},

  /**
   * Called automatically when the Vue component is created.
   */
  created() {
    this.calendarEventService = new CalendarEventsService();
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  /**
   * Called automatically when the Vue component is mounted.
   */
  mounted() {},

  // Provides the methods needed for this component.
  // @see https://vuejs.org/api/options-state.html#methods
  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastSuccess,
    /**
     * Handles the event of a user confirming the deleting an event.
     * @param event
     */
    eventDeleteConfirm(event) {
      // Setting a temporary constant to reference the user ID upon confirmation.
      const id = event.currentTarget.getAttribute('data-id');
      this.$confirm.require({
        message: 'Are you sure you want to delete this event?',
        icon: 'pi pi-exclamation-triangle',
        accept: () => {
          // Displaying the loading overlay.
          // This prevents the user from submitting the form more than once.
          this.isLoading = true;
          this.calendarEventService
            .delete(id)
            .then(() => {
              // Hiding the overlay panel.
              this.$refs.edit_event.hide();
              // Setting success message.
              this.toastSuccess('The event has been deleted.');
              // Enforcing FC to re-fetch the events from the server.
              this.$refs.masterCalendar.getApi().refetchEvents();
            })
            .catch((error) => {
              this.toastError(error);
            })
            .finally(() => {
              // Disabling the loading overlay.
              this.isLoading = false;
            });
        }
      });
    },

    /**
     * Returns the CI4 provided timestamp as a human-readable timestamp.
     * @param timestamp The timestamp.
     * @returns {string} The human-readable timestamp.
     */
    formatTimeStamp(timestamp) {
      if (!timestamp) {
        return '';
      }
      return formatCI4Timestamps(timestamp);
    },

    /**
     * Disables the buttons displayed within the dialog.
     * @param event
     */
    disableSubmitButtons(event) {
      this.disableButtons = event;
      this.isSubmitted = event;
    },

    /**
     * Returns true if, and only if, the specified start date is before the specified end date.
     * @param start The start date.
     * @param end The end date.
     * @returns {boolean} True if the start date is before the end date.
     */
    validateNewEventsDates(start, end) {
      return new moment(start) <= new moment(end);
    },

    /**
     * Adds the FC events to the events log.
     * This method is only for proof of concept.
     * @param message The message.
     */
    updateFCEventsLog(message) {
      this.fceventsLogs = '[' + ++this.fceventsCount + ']: ' + message + this.fceventsLogs;
    },

    /**
     * Shows the event dialog.
     */
    showNewEventDialog() {
      this.newEvent = {
        title: '',
        start: null,
        end: null
      };

      this.isSubmitted = false;
      this.disableButtons = false;
      this.isNewEventDialogShowing = true;
    },

    /**
     * Handles the event to show the edit event dialog box.
     * @param event The event.
     */
    showEditEventDialog(event) {
      this.isSubmitted = false;
      this.disableButtons = false;
      this.isEditEventDialogShowing = true;

      // Setting a temporary constant to reference the user ID upon confirmation.
      const id = event.currentTarget.getAttribute('data-id');
      let fcEvent = this.$refs.masterCalendar.getApi().getEventById(id);
      // console.log(fcEvent)

      this.editEvent = {
        id: fcEvent.id,
        title: fcEvent.title,
        start: fcEvent.start,
        end: fcEvent.end
      };
    },

    /**
     * Handles the event of the user submitting data for submission to the resource APi.
     */
    createNewEvent() {
      this.isSubmitted = true;
    },

    /**
     * Handles the event of the user submitting data for submission to the resource APi.
     */
    updateEditEvent() {
      this.isSubmitted = true;
    },

    /**
     * Processes the new event creation event returned by the Calendar Event Form component.
     * @param event The event.
     */
    processNewEventData(event) {
      // Displaying the loading overlay.
      // This prevents the user from submitting the form more than once.
      this.isLoading = true;

      let payload = {
        title: event.title,
        start: event.start,
        end: event.end
      };

      this.calendarEventService
        .create(payload)
        .then(() => {
          // Hiding the dialog box.
          this.isNewEventDialogShowing = false;
          this.toastSuccess('The event has been created.');
          // Refreshing the full calendar.
          let calendar = this.$refs.masterCalendar.getApi();
          calendar.refetchEvents();
        })
        .catch((error) => {
          this.toastError(error);
        })
        .finally(() => {
          // Resetting state.
          this.isLoading = false;
          this.isSubmitted = false;
          this.disableButtons = false;
        });
    },

    /**
     * Handles the event update approval event.
     * @param event The event.
     */
    processEditEventData(event) {
      console.log(event);
      // Displaying the loading overlay.
      // This prevents the user from submitting the form more than once.
      this.isLoading = true;

      let payload = {
        id: event.id,
        title: event.title,
        start: event.start,
        end: event.end
      };

      this.calendarEventService
        .update(event.id, payload)
        .then(() => {
          // Hiding the dialog box.
          this.isEditEventDialogShowing = false;
          this.toastSuccess('The event has been updated.');
          // Refreshing the full calendar.
          let calendar = this.$refs.masterCalendar.getApi();
          calendar.refetchEvents();
        })
        .catch((error) => {
          this.toastError(error);
        })
        .finally(() => {
          // Resetting state.
          this.isLoading = false;
          this.isSubmitted = false;
          this.disableButtons = false;
        });
    },

    /**
     * Handles any of the update events that come from FC and that are triggered by FC.
     * @param fcEvent The FC event.
     */
    updateFCEventFromFC(fcEvent) {
      let payload = {
        id: fcEvent.id,
        title: fcEvent.title,
        start: fcEvent.start,
        end: fcEvent.end
      };

      // Activating the loading spinner.
      this.isLoading = true;

      this.calendarEventService
        .update(payload.id, payload)
        .then(() => {
          this.toastSuccess('The event has been updated.');
          // Forcing FC to re-fetch the events from the server.
          this.$refs.masterCalendar.getApi().refetchEvents();
        })
        .catch((error) => {
          // Displaying errors in toast.
          this.toastError(error);
        })
        .finally(() => {
          // Turning the loading spinner off.
          this.isLoading = false;
        });
    }
  },

  // Setting up data points for this component.
  data() {
    // Setting constant to the Vue object for back reference from Full Calendar.
    const vthat = this;

    return {
      pageTitle: 'Full Calendar',
      fceventsCount: 0,
      fceventsLogs: '',
      // Provides the calendar event service.
      calendarEventService: null,
      // Determines if the loading overlay is showing.
      isLoading: false,
      // Determines if the new event dialog is showing.
      isNewEventDialogShowing: false,
      // Determines if the edit event dialog is showing.
      isEditEventDialogShowing: false,
      // Determines if the new event form has been submitted.
      isSubmitted: false,
      // Determines if the new event form is in the process of being submitted to the API.
      disableButtons: false,
      // Determines if the new event dates are invalid.
      isNewEventsDatesInvalid: false,

      // Stores data for creating a new event.
      newEvent: {
        title: '',
        start: null,
        end: null
      },

      editEvent: {
        id: 0,
        title: null,
        start: null,
        end: null
      },

      addEventCalendarValue: '',

      // Object for FC configurations and event handlers.
      calendarOptions: {
        /**
         * Handles the event for when FC requests events for displaying.
         * @param fetchInfo The fetch info.
         * @param successCallback The method to be called when the fetch of the data is successful.
         * @param failureCallback The method to be called when the fetch of the data has failed.
         */
        events(fetchInfo, successCallback, failureCallback) {
          vthat.updateFCEventsLog('Events fetch attempted.\n');
          vthat.updateFCEventsLog('FetchInfo Start DateTime: ' + fetchInfo.startStr + '\n');
          vthat.updateFCEventsLog('FetchInfo End DateTime: ' + fetchInfo.endStr + '\n');

          vthat.isLoading = true;
          vthat.calendarEventService
            .readByDateRange(fetchInfo.startStr, fetchInfo.endStr)
            .then((response) => {
              successCallback(response.data);
            })
            .catch((error) => {
              failureCallback(error);
            })
            .finally(() => {
              vthat.isLoading = false;
            });
        },

        // FC Configurations //

        // Determines if lazy fetching is active in FC.
        // @see https://fullcalendar.io/docs/lazyFetching
        lazyFetching: true,

        // Determining what the default view is for FC.
        // @see https://fullcalendar.io/docs/month-view
        initialView: 'dayGridMonth',
        // Determines what theme is applied to FC.
        // @see https://fullcalendar.io/docs/theming
        themeSystem: 'bootstrap',

        // Determines if the sticky header dates.
        // @see https://fullcalendar.io/docs/stickyHeaderDates
        stickyHeaderDates: 'auto',

        // Determines whether to fix the view’s horizontal scrollbar to the bottom of the viewport while scrolling.
        // @see https://fullcalendar.io/docs/stickyFooterScrollbar
        stickyFooterScrollbar: 'auto',

        // Default editing configurations.

        // Determines whether the events on the calendar can be modified.
        // @see https://fullcalendar.io/docs/editable
        editable: true,
        // Determines if the days/timeslots are selectable by clicking and dragging.
        // @see https://fullcalendar.io/docs/selectable
        selectable: false,

        // Identifies what FC plugins are enabled for FC.
        // @see https://fullcalendar.io/docs/plugin-index
        plugins: [dayGridPlugin, interactionPlugin, momentPlugin],

        // Defines any custom buttons to be used in the toolbar in the header or footer of FC.
        // @see https://fullcalendar.io/docs/customButtons
        customButtons: {
          // The reference of the button. To be used in `headerToolbar` or `footerToolbar`.
          addEvent: {
            // The text to display in the button.
            text: 'Add Event',

            // The accessibility hint. Default to `text`.
            // hint: '',

            /**
             * Handles the click event for the custom button defined.
             */
            click() {
              vthat.showNewEventDialog();
            }
          },
          returnHome: {
            text: 'Return Home',
            click() {
              window.location = AppState.baseUrl.get();
            }
          }
        },

        // Emphasizes certain time slots on the calendar.
        // @see https://fullcalendar.io/docs/businessHours
        businessHours: [
          {
            daysOfWeek: [1, 2, 3], // Monday, Tuesday, Wednesday
            startTime: '08:00', // 8am
            endTime: '18:00' // 6pm
          },
          {
            daysOfWeek: [4, 5], // Thursday, Friday
            startTime: '10:00', // 10am
            endTime: '16:00' // 4pm
          }
        ],

        // Determines what the FC header toolbar will be.
        // @see https://fullcalendar.io/docs/headerToolbar
        headerToolbar: {
          start: 'title',
          center: '',
          end: 'addEvent today prev,next'
        },

        // Determines what the FC footer toolbar will be.
        // @see https://fullcalendar.io/docs/footerToolbar
        footerToolbar: {
          start: 'returnHome',
          center: '',
          end: ''
        },

        // FC Event handlers //
        // Note: Due to how FC is handled, this is the correct place for capturing events from FC.
        // The FC event handlers below can be removed if not needed.

        /**
         * Handles the event when full calendar is lo
         * @param status True if FC is currently fetching data.
         */
        loading(status) {
          return status
            ? vthat.updateFCEventsLog('Loading activated.\n')
            : vthat.updateFCEventsLog('Loading deactivated.\n');
        },

        /**
         * Handles the event for when an FC event drag event has started.
         * @see https://fullcalendar.io/docs/eventDragStart
         */
        eventDragStart() {
          vthat.updateFCEventsLog('Drag event start.\n');
        },
        /**
         * Handles the event for when an FC event drag event has stopped.
         * @see https://fullcalendar.io/docs/eventDragStop
         */
        eventDragStop() {
          vthat.updateFCEventsLog('Drag event Stop.\n');
        },
        /**
         * Handles the event for when an FC event has been dropped.
         * @see https://fullcalendar.io/docs/eventDrop
         */
        eventDrop(event) {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event Drop.\n');
          vthat.updateFCEventFromFC(event.event);
        },
        /**
         * Handles the event for when an FC event resizing event has started.
         * @see https://fullcalendar.io/docs/eventResizeStart
         */
        eventResizeStart() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event resize start.\n');
        },
        /**
         * Handles the event for when an FC event resizing event has stopped.
         * @see https://fullcalendar.io/docs/eventResizeStop
         */
        eventResizeStop() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event resize stop.\n');
        },
        /**
         * Handles the event for when an FC event has been resized.
         * @see https://fullcalendar.io/docs/eventResize
         */
        eventResize(event) {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event resize.\n');
          vthat.updateFCEventFromFC(event.event);
        },
        /**
         * Handles the event for when a date square, or the actual number in the date square, is clicked.
         * @see https://fullcalendar.io/docs/dateClick
         */
        dateClick() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Date click.\n');
        },

        /**
         * Handles the event for when an FC event is clicked on.
         * @see https://fullcalendar.io/docs/eventClick
         */
        eventClick(event) {
          Promise.resolve(vthat.$refs.edit_event.hide()).then(() => {
            vthat.editEvent = {
              id: event.event.id,
              start: event.event.start,
              end: event.event.end,
              created_at: event.event.extendedProps.created_at,
              created_by: event.event.extendedProps.created_by,
              updated_at: event.event.extendedProps.updated_at,
              updated_by: event.event.extendedProps.updated_by
            };
            vthat.$refs.edit_event.show(event.jsEvent, event.jsEvent.target);
          });
        },

        /**
         * Handles the event for when the mouse hovers over, enters, an event.
         * @see https://fullcalendar.io/docs/eventMouseEnter
         */
        eventMouseEnter() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event enter.\n');
        },

        /**
         * Handles the event for when the mouse stops hovering over, leaves, an event.
         * @see https://fullcalendar.io/docs/eventMouseLeave
         */
        eventMouseLeave() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event leave.\n');
        },

        /**
         * Handles the event for when a new event is added to FC.
         * @see https://fullcalendar.io/docs/eventAdd
         */
        eventAdd() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event added.\n');
        },

        /**
         * Handles the event for when an FC event is changed within FC.
         * @see https://fullcalendar.io/docs/eventChange
         */
        eventChange() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event changed.\n');
        },

        /**
         * Handles the event for when an FC event is removed from FC.
         * @see https://fullcalendar.io/docs/eventRemove
         */
        eventRemove() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Event removed.\n');
        },
        /**
         * Handles the event for when an FC event is removed from FC.
         * @see https://fullcalendar.io/docs/eventsSet
         */
        eventsSet() {
          // Remove later.
          // This is only for debugging purposes.
          vthat.updateFCEventsLog('Events set.\n');
        }
      }
    };
  }
};
</script>

<template>
  <SALoadingOverlay v-show="isLoading"></SALoadingOverlay>

  <section class="container-fluid">
    <div class="row">
      <div class="col-12 mt-3">
        <h1>Full Calendar</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-8">
        <FullCalendar
          ref="masterCalendar"
          :options="calendarOptions" />
      </div>
      <div class="col-4">
        <div class="row">
          <div class="col-12">
            <h4>FC Events Log</h4>
            <SATextarea
              :modelValue="fceventsLogs"
              :fluid="true"
              style="height: 800px" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <Popover
    ref="edit_event"
    :showCloseIcon="true"
    :dismissable="true"
    id="edit_event_overlay_panel">
    <div>
      <div>
        Event Information
        <Divider />
      </div>
      <div>Created: {{ formatTimeStamp(editEvent.created_at) }} ({{ editEvent.created_by }})</div>
      <div>Updated: {{ formatTimeStamp(editEvent.updated_at) }} ({{ editEvent.updated_by ?? 'N/A' }})</div>
    </div>
    <div>
      <Divider />
      <SAButton
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="eventDeleteConfirm($event)"
        icon="pi pi-trash"
        iconPos="left"
        variant="text"
        :rounded="true"
        :data-id="editEvent.id" />
      <SAButton
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="showEditEventDialog($event)"
        icon="pi pi-pencil"
        iconPos="left"
        variant="text"
        :rounded="true"
        :data-id="editEvent.id" />
    </div>
  </Popover>

  <SADialog
    fieldID="new_event_dialog"
    :visible="isNewEventDialogShowing"
    constentStyle="width: 450px"
    header="New Event"
    :modal="true">
    <div class="container-fluid text-white p-4">
      <CalendarEventForm
        :submitted="isSubmitted"
        @disableDialogButtons="disableSubmitButtons($event)"
        @validSubmittedData="processNewEventData($event)">
      </CalendarEventForm>
    </div>
    <template #footer>
      <SAButton
        label="Cancel"
        fieldID="cancel-button"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="isNewEventDialogShowing = false"
        :disabled="disableButtons"
        icon="pi pi-times"
        iconPos="left" />
      <SAButton
        label="Save"
        fieldID="save-button"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="createNewEvent"
        :disabled="disableButtons"
        icon="pi pi-check"
        iconPos="left" />
    </template>
  </SADialog>

  <SADialog
    fieldID="edit_event_dialog"
    :visible="isEditEventDialogShowing"
    constentStyle="width: 450px"
    contentClass="container-fluid tex-white"
    header="Edit Event"
    :modal="true">
    <div class="container-fluid text-white p-4">
      <CalendarEventForm
        :submitted="isSubmitted"
        :currentEvent="editEvent"
        @disableDialogButtons="disableSubmitButtons($event)"
        @validSubmittedData="processEditEventData($event)">
      </CalendarEventForm>
    </div>
    <template #footer>
      <SAButton
        label="Cancel"
        fieldID="cancel-button"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="isNewEventDialogShowing = false"
        :disabled="disableButtons"
        icon="pi pi-times"
        iconPos="left" />
      <SAButton
        label="Save"
        fieldID="save-button"
        buttonType="button"
        severity="primary"
        :fullWidth="false"
        :hasWhiteBackground="false"
        @click="createNewEvent"
        :disabled="disableButtons"
        icon="pi pi-check"
        iconPos="left" />
    </template>
  </SADialog>

  <ConfirmPopup />
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
@import 'primeicons/primeicons.css';
#edit_event_overlay_panel .container-fluid {
  color: #fff;
}

#edit_event_overlay_panel .container-fluid .pi {
  color: #fff;
}
</style>
