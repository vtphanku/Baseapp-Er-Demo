// Provides the view for an example Form component. // @version 2.4.0_807_efb0ea2_2025-12-15_16:06:57
<script>
import PageTitleManager from '@/composables/PageTitleManager.js';
import Toast from 'primevue/toast';
import SAInputText from '@/components/standard/SAInputText.vue';
import Card from 'primevue/card';
import SACheckbox from '@/components/standard/SACheckbox.vue';
import useVuelidate from '@vuelidate/core';
import {requiredWithFieldName} from '@/composables/ValidationHelpers.js';
import {toastSuccess, toastError, toastUserError} from '@/composables/ToastHandlers';
import SAPassword from '@/components/standard/SAPassword.vue';
import SASelectButton from '@/components/standard/SASelectButton.vue';
import {email} from '@vuelidate/validators';
import SAButton from '@/components/standard/SAButton.vue';

/*
Usage:

<SAForm
 	:label="Please enter your first name"
 	:fieldID="first_name"
 	:type="text"
 	:hasError="undefined"
 	:hasWhiteBackground="true"
/>
*/

export default {
  // Name of the component.
  name: 'SAForm',

  /**
   * Called automatically when the Vue component is setting up.
   * @see https://vuejs.org/api/composition-api-setup.html
   */
  setup() {
    // Informing Vue that vuelidate is going to be used.
    return {v$: useVuelidate()};
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  /** Mounted **/
  async mounted() {},

  /** Data **/
  data() {
    return {
      pageTitle: 'Form component',
      showDialog: false,
      loading: false,
      //
      selectedOption: null,
      selectButtonOptions: [
        {id: 1, label: 'Red', value: 'Red'},
        {id: 2, label: 'Green', value: 'Green'},
        {id: 3, label: 'Blue', value: 'Blue'}
      ],
      selectedOptionErrorMessages: [],
      email: '',
      emailErrorMessages: [],
      password: '',
      passwordErrorMessages: [],
      readOrNot: false,
      readOrNotErrorMessages: [],
      formHasError: false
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
    SAButton,
    SASelectButton,
    SAPassword,
    Toast,
    // Fluid,
    SAInputText,
    Card,
    SACheckbox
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
      /**
       * Validation rules for the selectedOption input.
       */
      selectedOption: {
        requiredWithFieldName: requiredWithFieldName('Selecting an option')
      },
      /**
       * Validation rules for the email input.
       */
      email: {
        requiredWithFieldName: requiredWithFieldName('Email'),
        email: email
      },
      /**
       * Validation rules for the password input.
       */
      password: {
        requiredWithFieldName: requiredWithFieldName('Password')
      },
      /**
       * Validation rules for the readOrNot input.
       */
      readOrNot: {
        requiredWithFieldName: requiredWithFieldName('Reading the agreement')
      }
    };
  },

  /* Methods */
  methods: {
    /** @inheritDoc **/
    toastError,
    /** @inheritDoc **/
    toastSuccess,
    /** @inheritDoc **/
    toastUserError,
    /**
     * Submits the form.
     */
    async submitForm() {
      const isFormValid = await this.v$.$validate();
      if (!isFormValid) {
        this.checkForSelectedOptionErrorMessages();
        this.checkForEmailErrorMessages();
        this.checkForPasswordErrorMessages();
        this.checkForReadOrNotErrorMessages();
        // Displaying errors in toast.
        this.toastUserError('Please fix the errors in the form.');
        return;
      }
      this.loading = true;

      try {
        // api call here
        this.toastSuccess('Form submitted successfully.');
      } catch (error) {
        // Displaying errors in toast.
        this.toastError(error);
      } finally {
        this.loading = false;
      }
    },
    /**
     * Checks for error messages in the selectedOption input.
     */
    checkForSelectedOptionErrorMessages() {
      this.v$.selectedOption.$touch();
      this.selectedOptionErrorMessages = []; // Clear the error messages array
      if (this.v$.selectedOption.$errors.length > 0) {
        this.selectedOptionErrorMessages.push(this.v$.selectedOption.$errors[0].$message);
      }
    },
    /**
     * Checks for error messages in the email input.
     */
    checkForEmailErrorMessages() {
      this.v$.email.$touch();
      this.emailErrorMessages = []; // Clear the error messages array
      if (this.v$.email.$errors.length > 0) {
        this.emailErrorMessages.push(this.v$.email.$errors[0].$message);
      }
    },
    /**
     * Checks for error messages in the password input.
     */
    checkForPasswordErrorMessages() {
      this.v$.password.$touch();
      this.passwordErrorMessages = []; // Clear the error messages array
      if (this.v$.password.$errors.length > 0) {
        this.passwordErrorMessages.push(this.v$.password.$errors[0].$message);
      }
    },
    /**
     * Checks for error messages in the readOrNot input.
     */
    checkForReadOrNotErrorMessages() {
      this.v$.readOrNot.$touch();
      this.readOrNotErrorMessages = []; // Clear the error messages array
      if (this.v$.readOrNot.$errors.length > 0) {
        this.readOrNotErrorMessages.push(this.v$.readOrNot.$errors[0].$message);
      }
    },
    /**
     * Updates the selectedOption input value.
     * @param {string} newValue The new value.
     */
    updateSelectedOption(newValue) {
      this.selectedOption = newValue;
      this.checkForSelectedOptionErrorMessages();
      this.v$.selectedOption.$reset();
    },
    /**
     * Updates the email input value.
     * @param {string} newValue The new value.
     */
    updateEmail(newValue) {
      this.email = newValue;
      this.checkForEmailErrorMessages();
      this.v$.email.$reset();
    },
    /**
     * Updates the password input value.
     * @param {string} newValue The new value.
     */
    updatePassword(newValue) {
      this.password = newValue;
      this.checkForPasswordErrorMessages();
      this.v$.password.$reset();
    },
    /**
     * Updates the readOrNot input value.
     * @param {boolean} newValue The new value.
     */
    updateReadOrNot(newValue) {
      if (typeof newValue === 'string') {
        newValue = newValue === 'on';
      }
      this.readOrNot = newValue;
      this.checkForReadOrNotErrorMessages();
      this.v$.readOrNot.$reset();
    },
    /**
     * Clears the selected option error messages.
     */
    clearSelectedOptionErrorMessages() {
      this.v$.selectedOption.$reset();
      this.selectedOptionErrorMessages = []; // Clear the error messages array
    },
    /**
     * Clears the email error messages.
     */
    clearEmailErrorMessages() {
      this.v$.email.$reset();
      this.emailErrorMessages = []; // Clear the error messages array
    },
    /**
     * Clears the password error messages.
     */
    clearPasswordErrorMessages() {
      this.v$.password.$reset();
      this.passwordErrorMessages = []; // Clear the error messages array
    },
    /**
     * Clears the readOrNot error messages.
     */
    clearReadOrNotErrorMessages() {
      this.v$.readOrNot.$reset();
      this.readOrNotErrorMessages = []; // Clear the error messages array
    }
  },

  /** Watch **/
  watch: {
    /**
     * Watches the selectedOption input and updates the error messages accordingly.
     */
    selectedOption() {
      this.checkForSelectedOptionErrorMessages();
    },
    /**
     * Watches the email input and updates the error messages accordingly.
     */
    email() {
      this.checkForEmailErrorMessages();
    },
    /**
     * Watches the password input and updates the error messages accordingly.
     */
    password() {
      this.checkForPasswordErrorMessages();
    },
    /**
     * Watches the readOrNot input and updates the error messages accordingly.
     */
    readOrNot() {
      this.checkForReadOrNotErrorMessages();
    }
  },
  computed: {
    /**
     * Returns true if the selected option input has error messages.
     * @returns {boolean}
     */
    selectedOptionHasError() {
      return this.selectedOptionErrorMessages.length > 0;
    },
    /**
     * Returns true if the email input has error messages.
     * @returns {boolean}
     */
    emailHasError() {
      return this.emailErrorMessages.length > 0;
    },
    /**
     * Returns true if the password input has error messages.
     * @returns {boolean}
     */
    passwordHasError() {
      return this.passwordErrorMessages.length > 0;
    },
    /**
     * Returns true if the readOrNot input has error messages.
     * @returns {boolean}
     */
    readOrNotHasError() {
      return this.readOrNotErrorMessages.length > 0;
    }
  }
};
</script>

<template>
  <Card class="p-2 p-md-4 py-5 flex justify-center">
    <template #content>
      <div class="row mt-4">
        <div class="col-12">
          <SASelectButton
            :modelValue="this.selectedOption"
            :disabled="this.loading"
            :hasError="selectedOptionHasError"
            :options="selectButtonOptions"
            dataKey="id"
            label="Please select a color"
            :onWhiteBackground="false"
            :maxWidth="false"
            :allowEmpty="false"
            :fullWidthLabel="true"
            :allowVerticalLayout="false"
            :allowHorizontalScroll="false"
            :errorMessage="selectedOptionErrorMessages[0]"
            @update:modelValue="this.updateSelectedOption($event)"
            @update:isError="this.clearSelectedOptionErrorMessages()" />
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <SAInputText
            fieldID="email"
            :modelValue="email"
            :disabled="loading"
            :hasError="emailHasError"
            :hasWhiteBackground="false"
            :maxWidth="false"
            label="Email"
            :errorMessage="emailErrorMessages[0]"
            @update:modelValue="this.updateEmail($event)"
            @update:isError="this.clearEmailErrorMessages()" />
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <SAPassword
            :modelValue="password"
            fieldID="password"
            label="Password"
            :hasError="passwordHasError"
            :hasWhiteBackground="false"
            :feedback="false"
            :maxWidth="true"
            name="password"
            :toggleMask="true"
            :errorMessage="passwordErrorMessages[0]"
            @update:modelValue="password = $event"
            @update:isError="this.v$.password.$reset()"
            @update:validate="this.v$.password.$touch()" />
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-12">
          <div
            class="d-flex align-items-start flex-column"
            style="gap: 1rem">
            <SACheckbox
              :modelValue="readOrNot"
              binary
              fieldID="readOrNot"
              label="I have read it."
              name="readOrNot"
              :required="true"
              :has-error="readOrNotHasError"
              :error-message="readOrNotErrorMessages[0]"
              :disabled="this.loading"
              labelPosition="right"
              @update:modelValue="this.updateReadOrNot($event)"
              @update:isError="this.clearReadOrNotErrorMessages()" />
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col d-flex justify-content-center">
          <SAButton
            :disabled="loading"
            label="Submit"
            fieldID="submit-button"
            buttonType="submit"
            severity="secondary"
            :fullWidth="false"
            :hasWhiteBackground="false"
            @click="submitForm"
            icon="pi pi-plus"
            iconPos="left" />
        </div>
      </div>
    </template>
  </Card>
  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
