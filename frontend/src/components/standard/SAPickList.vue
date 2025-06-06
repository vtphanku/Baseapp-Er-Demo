// Provides a PickList component. // * @version 2.1.3_483_e5e57ea_2025-06-06_13:02:49
<script>
import PickList from 'primevue/picklist'

/*
Usage:

-- On dark background
<SAPickList v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAPickList v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAPickList',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    if (this.errorMessage) this.theErrorMessage = this.errorMessage
    if (this.modelValue) this.theValue = this.modelValue
    this.isError = this.hasError
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theValue: '',
      isError: false,
      theErrorMessage: 'required',
      selectedItems: null,
    }
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: { type: String, default: 'An error occurred' },
    fieldID: { type: String, default: '' },
    hasError: { type: Boolean, default: false },
    hasWhiteBackground: { type: Boolean, default: false },
    label: { type: String, default: '' },
    loading: Boolean,
    showSourceHeader: { type: Boolean, default: true },
    sourceHeader: { type: String, default: 'Available' },
    showTargetHeader: { type: Boolean, default: true },
    targetHeader: { type: String, default: 'Selected' },
    whatToShow: { type: String, default: 'name' },
    withSecondaryColors: { type: Boolean, default: false },
    /**
     * The props below are used for the listbox component.
     */
    ariaLabel: { type: [null, String], default: null },
    ariaLabelledby: { type: [null, String], default: null },
    autoOptionFocus: { type: Boolean, default: true },
    breakpoint: { type: [null, String], default: '960px' },
    buttonProps: { type: [null, Object], default: null },
    dataKey: { type: [null, String], default: null },
    focusOnHover: { type: Boolean, default: true },
    listStyle: { type: [null, String], default: null },
    metaKeySelection: { type: Boolean, default: false },
    modelValue: {
      type: Array,
      default: () => [[], []], // Two-dimensional array: [sourceItems, targetItems]
      validator(value) {
        return (
          Array.isArray(value) &&
          value.length === 2 &&
          Array.isArray(value[0]) &&
          Array.isArray(value[1])
        )
      }
    },
    moveAllToTargetProps: { type: [null, Object], default: null },
    moveAllToSourceProps: { type: [null, Object], default: null },
    moveBottomButtonProps: { type: [null, Object], default: null },
    moveDownButtonProps: { type: [null, Object], default: null },
    moveTopButtonProps: { type: [null, Object], default: null },
    moveToSourceProps: { type: [null, Object], default: null },
    moveToTargetProps: { type: [null, Object], default: null },
    moveUpButtonProps: { type: [null, Object], default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    responsive: { type: Boolean, default: true },
    scrollHeight: { type: String, default: '14rem' },
    selection: {
      type: Array,
      default: () => [[], []], // Two-dimensional array: [sourceItems, targetItems]
      validator(value) {
        return (
          Array.isArray(value) &&
          value.length === 2 &&
          Array.isArray(value[0]) &&
          Array.isArray(value[1])
        )
      }
    },
    showSourceControls: { type: Boolean, default: true },
    showTargetControls: { type: Boolean, default: true },
    striped: { type: Boolean, default: false },
    tabindex: { type: [null, String, Number], default: null },
    unstyled: { type: Boolean, default: false }
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},
  /* Components */
  components: {
    PickList
  },
  /* Methods */
  methods: {},
  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue
    },
    /**
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    hasError(newVal) {
      this.isError = newVal
    }
  }
}
</script>

<template>
  <PickList
    v-model="theValue"
    :data-key="dataKey"
    :selection="selection"
    :meta-key-selection="metaKeySelection"
    :auto-option-focus="autoOptionFocus"
    :focus-on-hover="focusOnHover"
    :listStyle="listStyle"
    :responsive="responsive"
    :breakpoint="breakpoint"
    :striped="striped"
    :tabindex="tabindex"
    :scroll-height="scrollHeight"
    :button-props="{ class: this.withSecondaryColors ? 'btn-secondary' : '' }"
    :move-up-button-props="moveUpButtonProps"
    :move-top-button-props="moveTopButtonProps"
    :move-down-button-props="moveDownButtonProps"
    :move-bottom-button-props="moveBottomButtonProps"
    :move-to-source-props="moveToSourceProps"
    :move-to-target-props="moveToTargetProps"
    :move-all-to-source-props="moveAllToSourceProps"
    :move-all-to-target-props="moveAllToTargetProps"
    :aria-label="ariaLabel"
    :aria-labelledby="ariaLabelledby"
    :disabled="loading"
    :pt="pt"
    :ptOptions="ptOptions"
    :show-source-controls="showSourceControls"
    :show-target-controls="showTargetControls"
    :unstyled="unstyled"
  >
    <template v-if="showSourceHeader" #sourceheader> Available </template>
    <template v-if="showTargetHeader" #targetheader> Assigned </template>
    <template #option="slotProps">
      {{ slotProps.item[whatToShow] }}
    </template>
  </PickList>
</template>

<style scoped></style>
