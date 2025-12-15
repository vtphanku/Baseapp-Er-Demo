// Provides the loading overlay for the entire application.
// @version 2.4.0_807_efb0ea2_2025-12-15_16:06:57

<script>
import InputText from 'primevue/inputtext';
import Calendar from 'primevue/calendar';
import useVuelidate from '@vuelidate/core';
import {required} from '@vuelidate/validators';
import moment from 'moment';

/**
 * Provides the manage users view.
 */
export default {
  // Name of this component.
  name: 'CalendarEventForm',
  // The components that this components use.
  components: {
    InputText,
    Calendar
  },
  // The props expected by this component.
  props: ['event', 'submitted', 'currentEvent'],
  // Defines what emits will be provided from this component.
  emits: ['invalidFormData', 'disableDialogButtons', 'validSubmittedData'],

  /**
   * Called automatically when the Vue component is setting up.
   * @see https://vuejs.org/api/composition-api-setup.html
   */
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {v$: useVuelidate()};
  },

  mounted() {
    if (this.currentEvent) {
      this.newEvent = this.currentEvent;
      this.newEvent.end = this.calculateInclusiveEndDate(this.newEvent.end);
    }
  },

  /**
   * Specifies the data for this component.
   */
  data() {
    return {
      // Determines if this component is validating data.
      isValidating: false,
      // Determines if the start date is before the end date during validation.
      isNewEventsDatesInvalid: false,
      // An object that contains the new event data provided.
      newEvent: {
        title: '',
        start: null,
        end: null
      }
    };
  },

  // Defines the watchers for this component.
  watch: {
    submitted(newValue) {
      if (newValue) {
        this.validateForm();
      }
    }
  },

  // Defines the methods within this component.
  methods: {
    /**
     * Removes one day to the specified date to make the end date inclusive.
     * @param date
     * @returns {string|*}
     */
    calculateInclusiveEndDate(date) {
      return new Date(new moment(date).subtract(1, 'days').format('MM/DD/YYYY'));
    },

    /**
     * Adds one day to the specified date to make the end date exclusive.
     * @param date The date.
     * @returns {string} The formatted date string.
     */
    calculateExclusiveEndDate(date) {
      return new moment(date).add(1, 'days').format('YYYY-MM-DD');
    },

    /**
     * Resets the custom validations.
     */
    clearCustomValidations() {
      this.isNewEventsDatesInvalid = false;
      this.isValidating = false;
    },

    /**
     * Causes this component to validate the data provided by the user.
     * @returns {Promise<void>}
     */
    async validateForm() {
      // Disabling the dialog box buttons.
      this.$emit('disableDialogButtons', true);
      // Indicating the form is validating.
      this.isValidating = true;
      this.isNewEventsDatesInvalid = false;

      // Telling the Vuelidate that the form is now dirty.
      this.v$.$touch();

      //   this.isNewEventsDatesInvalid = false;

      // Requesting for Vuelidate to validate the form.
      const isValid = await this.v$.$validate();

      if (!isValid) {
        // Is the data in the form invalid?
        this.$emit('disableDialogButtons', false);
        // The data in the form is not valid.
        // Returning as there is nothing to do.
        return;
      }

      if (!this.validateNewEventsDates(this.newEvent.start, this.newEvent.end)) {
        this.isNewEventsDatesInvalid = true;
        // Is the data in the form invalid?
        this.$emit('disableDialogButtons', false);
        return;
      }

      this.newEvent = this.convertNewEventDatesToISO(this.newEvent);
      this.newEvent.end = this.calculateExclusiveEndDate(this.newEvent.end);

      this.$emit('validSubmittedData', this.newEvent);
    },

    /**
     * Returns true if, and only if, the specified start date is after the specified end date.
     * @param start The start date.
     * @param end The end date.
     * @returns {boolean}
     */
    validateNewEventsDates(start, end) {
      start = new moment(start);
      end = new moment(end);

      return start <= end;
    },

    /**
     * Converts the start and end dates within the payload to ISO format.
     * @param newPayload The payload.
     * @returns {*}
     */
    convertNewEventDatesToISO(newPayload) {
      function processDate(date) {
        return new moment(date, 'L').format('YYYY-MM-DD');
      }

      newPayload.start = processDate(newPayload.start.toLocaleDateString());
      newPayload.end = processDate(newPayload.end.toLocaleDateString());

      return newPayload;
    }
  },

  // Validation configuration for Vuelidate.
  // @see https://vuelidate-next.netlify.app/advanced_usage.html#providing-global-config-to-your-vuelidate-instance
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
      newEvent: {
        title: {required},
        start: {required},
        end: {required}
      }
    };
  }
};
</script>

<template>
  <div>
    <div class="p-fluid grid p-3">
      <div class="field col-12">
        <label for="newEventTitle">Event Title</label>
        <InputText
          id="newEventTitle"
          type="text"
          v-model.trim="newEvent.title"
          autofocus
          :class="{'p-invalid': isValidating && v$.newEvent.title.$error}" />
        <div v-if="v$.newEvent.title.$error">
          <div
            v-for="error in v$.newEvent.title.$errors"
            :key="error">
            <small class="p-error">{{ error.$message }}</small>
          </div>
        </div>
      </div>
    </div>
    <div class="p-fluid grid p-3">
      <div class="field col-12">
        <label for="newEventStartCalendar">Event Start</label>
        <span>
          <Calendar
            id="newEventStartCalendar"
            v-model="newEvent.start"
            :class="{
              'p-invalid': isValidating && (v$.newEvent.start.$error || isNewEventsDatesInvalid)
            }"
            :manualInput="false"
            :showTime="false"
            hourFormat="12"
            @blur="clearCustomValidations" />
        </span>
        <div
          v-if="isNewEventsDatesInvalid"
          class="p-error">
          The start date cannot be before the end date.
        </div>
        <div v-if="isValidating && v$.newEvent.start.$error">
          <div
            v-for="error in v$.newEvent.start.$errors"
            :key="error">
            <small class="p-error">{{ error.$message }}</small>
          </div>
        </div>
      </div>
    </div>
    <div class="p-fluid grid p-3">
      <div class="field col-12">
        <label for="newEventEndCalendar">Event End</label>
        <span>
          <Calendar
            id="newEventEndCalendar"
            v-model="newEvent.end"
            :class="{
              'p-invalid': isValidating && (v$.newEvent.end.$error || isNewEventsDatesInvalid)
            }"
            :manualInput="false"
            :showTime="false"
            @blur="clearCustomValidations" />
        </span>
        <div
          v-if="isNewEventsDatesInvalid"
          class="p-error">
          The start date cannot be before the end date.
        </div>
        <div v-if="isValidating && v$.newEvent.end.$error">
          <div
            v-for="error in v$.newEvent.end.$errors"
            :key="error">
            <small class="p-error">{{ error.$message }}</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
