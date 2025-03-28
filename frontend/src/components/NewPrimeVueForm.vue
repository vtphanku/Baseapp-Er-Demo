// Provides the blank component view. // @version 1.7.2_229_d1df6d5_2025-03-28_09:38:44

<script>
import PageTitleManager from '@/composables/PageTitleManager.js'
import Toast from 'primevue/toast'
import InputText from 'primevue/inputtext'
import Message from 'primevue/message'
import Password from 'primevue/password'
import Fluid from 'primevue/fluid'
import PVButton from 'primevue/button'
import FloatLabel from 'primevue/floatlabel'
import { Form as PVForm } from '@primevue/forms'
import Card from 'primevue/card'
import Checkbox from 'primevue/checkbox'
// import { zodResolver } from '@primevue/forms/resolvers/zod';
// import { z } from 'zod';

export default {
  // Name of the component.
  name: 'FormExample',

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
      pageTitle: 'Form Example',
      showDialog: false,
      initialValues: {
        username: '',
        password: ''
      },
      read: false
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
    Checkbox,
    Card,
    Toast,
    Fluid,
    InputText,
    Message,
    Password,
    PVForm,
    PVButton,
    FloatLabel
  },

  /* Methods */
  methods: {
    onFormSubmit(e) {
      if(e.errors) {
        console.log(e.errors)
        this.$toast.add({ severity: 'error', summary: 'Form is invalid.', life: 3000 })
        return;
      }
      // e.originalEvent: Represents the native form submit event.
      // e.valid: A boolean that indicates whether the form is valid or not.
      // e.states: Contains the current state of each form field, including validity status.
      // e.errors: An object that holds any validation errors for the invalid fields in the form.
      // e.values: An object containing the current values of all form fields.
      // e.reset: A function that resets the form to its initial state.

      if (e.valid) {
        this.$toast.add({ severity: 'success', summary: 'Form is submitted.', life: 3000 })
      }
    }
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <Card class="p-2 p-md-4 py-5 flex justify-center">
    <template #content>
      <Fluid>
        <PVForm
          :initialValues="this.initialValues"
          class="flex flex-col w-full sm:w-60"
          @submit="onFormSubmit"
        >
          <div class="flex flex-col">
            <FloatLabel>
              <InputText fluid name="username" type="text" />
              <label for="username">Username</label>
            </FloatLabel>
            <Message
              v-if="this.initialValues.username?.invalid"
              severity="error"
              size="small"
              variant="simple"
            >
              {{ this.initialValues.username.error.message }}
            </Message>
          </div>
          <br />
          <div class="flex flex-col">
            <FloatLabel>
              <Password :feedback="false"
                        fluid
                        name="password"
                        toggleMask />
              <label for="password">Password</label>
            </FloatLabel>
            <Message
              v-if="this.initialValues.password?.invalid"
              severity="error"
              size="small"
              variant="simple"
            >
              <ul class="my-0 px-4 flex flex-col">
                <li v-for="(error, index) of this.initialValues.password.errors" :key="index">
                  {{ error.message }}
                </li>
              </ul>
            </Message>
          </div>
          <div class="row">
            <div class="col mt-4">
              <div class="d-flex align-items-center" style="gap: 1rem">
                <Checkbox v-model="read" binary inputId="readOrNot2" />
                <label for="readOrNot2" class="mb-0"> I have read it. </label>
              </div>
            </div>
          </div>
          <br />
          <PVButton label="Submit" severity="secondary" type="submit" />
        </PVForm>
      </Fluid>
    </template>
  </Card>

  <Toast position="top-left" />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
