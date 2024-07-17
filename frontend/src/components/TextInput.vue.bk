// Provides a input field with error reporting.
// @version 1.5.2_194_522564f_2024-04-24_11:58:18

<template>
  <div :class="currentClass">
    <FloatLabel>
      <InputText
          :id="theFieldID"
          v-model="message"
          :class="{ 'p-invalid': isError, max_width: true }"
          :disabled="isLoading"
          type="text"
          @focus="$emit('update:errorCleared')"
          @input="$emit('update:modelValue', $event.target.value)"
      />
      <label :for="theFieldID">{{ theLabel }}</label>
    </FloatLabel>
  </div>
  <small v-if="isError" class="p-error">{{ theErrorMessage }}</small>
</template>

<script>
// noinspection JSUnusedGlobalSymbols
import {getUID} from '@/composables/CI4Converters'
import InputText from 'primevue/inputtext'
import FloatLabel from "primevue/floatlabel";

export default {
  // Name of the component.
  name: 'TextInput',

  /* Setup */
  setup() {
  },

  /* Created */
  created() {
    if (this.fieldID) {
      this.theFieldID = this.fieldID
    } else {
      this.theFieldID = getUID()
    }

    if (this.loading) {
      this.isLoading = this.loading
    }

    if (this.displayLabel) {
      this.theLabel = this.displayLabel
    }

    if (this.errorMessage) {
      this.theErrorMessage = this.errorMessage
    }

    this.isError = this.hasError
  },

  /* Mounted */
  mounted() {
    if (this.onDarkBackground) {
      this.currentClass = this.darkBackgroundClass
    }

    this.message = this.modelValue;
  },

  /* Data */
  data() {
    return {
      currentClass: 'float_label_white_background p-float-label',
      darkBackgroundClass: 'p-float-label',
      theFieldID: '',
      theLabel: '',
      theErrorMessage: '',
      isLoading: false,
      isError: false,
      message: '',
    }
  },

  /* Props */
  props: {
    onDarkBackground: Boolean,
    modelValue: String,
    fieldID: String,
    loading: Boolean,
    displayLabel: String,
    errorMessage: String,
    hasError: Boolean
  },

  /* Emits */
  emits: [
    'update:modelValue',
    'update:errorCleared',
  ],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    InputText,
    FloatLabel,
  },

  /* Methods */
  methods: {

  },

  /* Watch */
  watch: {
    /**
     * Watches for changes in the `loading` prop.
     * @param newValue The new value.
     */
    loading(newValue) {
      this.isLoading = newValue
    },

    /**
     * Watches for changes in the `hasError` prop.
     * @param newValue
     */
    hasError(newValue) {
      this.isError = newValue
    }
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>
