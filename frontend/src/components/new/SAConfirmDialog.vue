// Provides a confirm dialog. // * @version 2.0.0_330_610ea19_2025-05-01_16:12:44
<script>
import { getUID } from '@/composables/CI4Converters.js'
import ConfirmDialog from 'primevue/confirmdialog';
import SAButton from '@/components/new/SAButton.vue'

/*
Usage:

-- On dark background
<SAConfirmDialog v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAConfirmDialog v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAConfirmDialog',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    if(this.SAButtonProps && Object.keys(this.SAButtonProps).length > 0) {
      this.theSAButtonProps = {
        ...this.theSAButtonProps,
        ...this.SAButtonProps
      }
    }
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theSAButtonProps: {
        fieldID: getUID(),
        label: 'Confirm',
        buttonType: 'button',
        severity: 'secondary',
        fullWidth: false,
        hasWhiteBackground: true,
        ariaLabel: '',
        customStyle: 'width: 100px;',
      }
    }
  },

  /* Props */
  props: {
    /**
     * Custom properties for the component.
     */
    SAButtonProps: {
      type: Object,
    },
    acceptCallbackFn: { type: Function, default: () => {}},
    rejectCallbackFn: { type: Function, default: () => {}},
    // Confirmation options
    target: { type: [HTMLElement, null], default: null },
    header: { type: String, default: null },
    message: { type: String, default: null },
    confirmationOptionGroup: { type: String, default: null },
    position: {
      type: String,
      default: 'center',
      validator: (value) => ['left', 'right', 'top', 'bottom', 'center', 'topleft', 'topright', 'bottomleft', 'bottomright'].includes(value)
    },
    icon: { type: String, default: null },
    blockScroll: { type: Boolean, default: false },
    appendTo: {
      type: [HTMLElement, String],
      default: 'body',
      validator: (value) => ['body', 'self'].includes(value) || value instanceof HTMLElement
    },
    modal: { type: Boolean, default: false },
    accept: { type: Function, default: null },
    reject: { type: Function, default: null },
    onShow: { type: Function, default: null },
    onHide: { type: Function, default: null },
    acceptLabel: { type: String, default: null },
    rejectLabel: { type: String, default: null },
    acceptIcon: { type: String, default: null },
    rejectIcon: { type: String, default: null },
    acceptClass: { type: String, default: null },
    rejectClass: { type: String, default: null },
    defaultFocus: {
      type: String,
      default: null,
      validator: (value) => ['accept', 'reject'].includes(value)
    },
    rejectProps: { type: Object, default: null },
    acceptProps: { type: Object, default: null },
    /**
     * Props for the ConfirmDialog component from PrimeVue.
     */
    group: { type: String, default: null },
    breakpoints: { type: Object, default: null }, // Assuming ConfirmDialogBreakpoints is an object
    draggable: { type: Boolean, default: true },
    dt: { type: null, default: null },
    pt: { type: Object, default: null }, // Assuming PassThrough<ConfirmDialogPassThroughOptions> is an object
    ptOptions: { type: null, default: null },
    unstyled: { type: Boolean, default: false }
  },

  /* Emits */
  emits: [],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SAButton,
    ConfirmDialog
  },

  /* Methods */
  methods: {
    confirm1() {
      this.$confirm.require({
        message: this.message,
        header: this.header,
        icon: this.icon,
        rejectProps: this.rejectProps,
        acceptProps: this.acceptProps,

        accept: () => {
          this.acceptCallbackFn()
        },
        reject: () => {
          this.rejectCallbackFn()
        }
      });
    },
  },

  /** Watch **/
  watch: {
  }
}
</script>

<template>
  <ConfirmDialog></ConfirmDialog>
  <SAButton
    :label="this.theSAButtonProps.label"
    :buttonType="this.theSAButtonProps.buttonType"
    :severity="this.theSAButtonProps.severity"
    :fullWidth="this.theSAButtonProps.fullWidth"
    :hasWhiteBackground="this.theSAButtonProps.hasWhiteBackground"
    :onClick="this.confirm1"
    :ariaLabel="this.theSAButtonProps.ariaLabel"
    :full-width="this.theSAButtonProps.fullWidth"
    :custom-style="this.theSAButtonProps.customStyle"
  />
</template>

<style scoped></style>
