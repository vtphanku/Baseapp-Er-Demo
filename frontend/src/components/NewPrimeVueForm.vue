// Provides the blank component view.
// @version 1.7.1_229_c0bd96a_2024-12-05_14:21:32

<script>
import PageTitleManager from '@/composables/PageTitleManager.js';
import Toast from 'primevue/toast';
import InputText from 'primevue/inputtext';
import Message from 'primevue/message';
import Password from 'primevue/password';
import Fluid from 'primevue/fluid';
import PVButton from 'primevue/button';
import FloatLabel from "primevue/floatlabel";
import {Form as PVForm} from "@primevue/forms"
// import { zodResolver } from '@primevue/forms/resolvers/zod';
// import { z } from 'zod';

export default {
  // Name of the component.
  name: 'FormExample',

  /** Setup **/
  setup() {
  },

  /** Created **/
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  /** Mounted **/
  async mounted() {
  },

  /** Data **/
  data() {
    return {
      pageTitle: 'Form Example',
      showDialog: false,
      initialValues: {
        username: '',
        password: ''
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
    Toast,
    Fluid,
    InputText,
    Message,
    Password,
    PVForm,
    PVButton,
    FloatLabel,
  },

  /* Methods */
  methods: {
    onFormSubmit(e) {
      // e.originalEvent: Represents the native form submit event.
      // e.valid: A boolean that indicates whether the form is valid or not.
      // e.states: Contains the current state of each form field, including validity status.
      // e.errors: An object that holds any validation errors for the invalid fields in the form.
      // e.values: An object containing the current values of all form fields.
      // e.reset: A function that resets the form to its initial state.

      if (e.valid) {
        this.$toast.add({severity: 'success', summary: 'Form is submitted.', life: 3000});
      }
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <div class="row">
    <div class="col">
      <Fluid class="card flex justify-center">
        <PVForm :initialValues="this.initialValues"
                class="flex flex-col gap-4 w-full sm:w-60"
                @submit="onFormSubmit">
          <div class="flex flex-col gap-1">
            <FloatLabel>
              <InputText fluid
                         name="username"
                         placeholder="Username"
                         type="text"/>
              <label for="username">Username</label>
            </FloatLabel>
            <Message v-if="this.initialValues.username?.invalid"
                     severity="error"
                     size="small"
                     variant="simple">
              {{ this.initialValues.username.error.message }}
            </Message>
          </div>
          <div class="flex flex-col gap-1">
            <Password :feedback="false"
                      fluid name="password"
                      placeholder="Password"
                      toggleMask/>
            <Message v-if="this.initialValues.password?.invalid"
                     severity="error"
                     size="small"
                     variant="simple">
              <ul class="my-0 px-4 flex flex-col gap-1">
                <li v-for="(error, index) of this.initialValues.password.errors"
                    :key="index">{{ error.message }}
                </li>
              </ul>
            </Message>
          </div>
          <PVButton label="Submit"
                    severity="secondary"
                    type="submit"/>
        </PVForm>
      </Fluid>
    </div>
  </div>
  <Toast position="top-left"/>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
