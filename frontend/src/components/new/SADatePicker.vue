// Provides the blank component view. // @version 2.0.0_283_882b49e_2025-04-11_16:51:15

<script>
import DatePicker from 'primevue/datepicker'
import { getUID } from '@/composables/CI4Converters.js'

export default {
  // Name of the component.
  name: 'SADatePicker',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID()
    if (this.modelValue) this.theModelValue = this.modelValue
    if (this.dateFormat) this.theDateFormat = this.dateFormat
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theModelValue: '',
      theDateFormat: 'mm/dd/yy'
    }
  },

  /* Props */
  props: {
    fieldID: {
      type: String,
      default: ''
    },
    modelValue: {
      type: String,
      default: ''
    },
    dateFormat: {
      type: String,
      default: 'mm/dd/yy'
    }
  },

  /* Emits */
  emits: ['click'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    DatePicker
  },

  /* Methods */
  methods: {
  },

  /** Watch **/
  watch: {}
}
</script>

<template>
  <DatePicker :id="theFieldID"
              :date-format="this.theDateFormat"
  />
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
