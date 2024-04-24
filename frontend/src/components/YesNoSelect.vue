// Provides a Yes/No select button component.
// @version 1.5.2_194_522564f_2024-04-24_11:58:18

<template>
  <label :for="theFieldID">{{ theLabel }}</label>
  <SelectButton :id="theFieldID"
                :v-model="selected"
                :class="{'p-invalid': isError}"
                :disabled="isLoading"
                :options="YesNoOptions"
                dataKey="id"
                optionLabel="label"
                optionValue="value"
                @change="onChange()"
                @focus="onFocus()"
  />
  <small v-if="isError" class="p-error">
    Please select yes or no.
  </small>
</template>

<script>

// noinspection JSUnusedGlobalSymbols
import SelectButton from "primevue/selectbutton";
import {YesNoOptions} from "@/composables/CommonOptions";
import {getUID} from "@/composables/CI4Converters";

export default {
  // Name of the component.
  name: 'YesNoSelect',

  /* Setup */
  setup() {
  },

  /* Created */
  created() {
    if (this.fieldID) {
      this.theFieldID = this.fieldID;
    } else {
      this.theFieldID = getUID();
    }

    if (this.loading) {
      this.isLoading = this.loading;
    }

    if (this.displayLabel) {
      this.theLabel = this.displayLabel;
    }

    this.isError = this.hasError;
  },

  /* Mounted */
  mounted() {
  },

  /* Data */
  data() {
    return {
      theFieldID: '',
      selected: null,
      YesNoOptions: YesNoOptions,
      theLabel: '',
      isLoading: false,
      isError: false,
    };
  },

  /* Props */
  props: [
      'modelValue',
      'fieldID',
      'loading',
      'displayLabel',
      'hasError',
  ],

  /* Emits */
  emits: [
    'valueUpdated',
    'obtainedFocus',
  ],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    SelectButton,
  },

  /* Methods */
  methods: {
    /**
     * Emits the focus event.
     */
    onFocus() {
      this.$emit('obtainedFocus');
      this.isError = false;
    },

    /**
     * Emits the
     */
    onChange() {
      this.$emit('valueUpdated', this.selected);
    }
  },

  /* Watch */
  watch: {
    /**
     * Watches for changes in the `loading` prop.
     * @param newValue The new value.
     */
    loading(newValue) {
      this.isLoading = newValue;
    },

    /**
     * Watches for changes in the `hasError` prop.
     * @param newValue
     */
    hasError(newValue) {
      this.isError = newValue;
    },
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
</style>

