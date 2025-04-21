// Provides a input field for alpha numerical. // * @version 2.0.0_298_9f321d9_2025-04-21_15:20:57
<script>
import OrderList from 'primevue/orderlist'

/*
Usage:

-- On dark background
<SAOrderList v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>

-- On white background
<SAOrderList v-model="this.newEmployee.preferred_name"
             :hasError="this.v$.newEmployee.preferred_name.$error"
             :disabled="this.pageLoading"
             label="Preferred name"
             :hasWhiteBackground="true"
             @update:isError="this.v$.newEmployee.preferred_name.$reset()"/>
*/

export default {
  // Name of the component.
  name: 'SAOrderList',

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
      allItems: [
        { name: 'New York', id: 'NY' },
        { name: 'Rome', id: 'RM' },
        { name: 'London', id: 'LDN' },
        { name: 'Istanbul', id: 'IST' },
        { name: 'Paris', id: 'PRS' }
      ],
    }
  },

  /* Props */
  props: {
    modelValue: { type: [null, Array], default: null },
    dataKey: { type: [null, String], default: null },
    selection: { type: [null, Array], default: null },
    metaKeySelection: { type: Boolean, default: false },
    autoOptionFocus: { type: Boolean, default: true },
    focusOnHover: { type: Boolean, default: true },
    listStyle: { type: [null, String], default: null },
    responsive: { type: Boolean, default: true },
    breakpoint: { type: [null, String], default: '960px' },
    striped: { type: Boolean, default: false },
    tabindex: { type: [null, String, Number], default: null },
    scrollHeight: { type: String, default: '14rem' },
    buttonProps: { type: [null, Object], default: null },
    moveUpButtonProps: { type: [null, Object], default: null },
    moveTopButtonProps: { type: [null, Object], default: null },
    moveDownButtonProps: { type: [null, Object], default: null },
    moveBottomButtonProps: { type: [null, Object], default: null },
    ariaLabel: { type: [null, String], default: null },
    ariaLabelledby: { type: [null, String], default: null },
    pt: { type: [null, Object], default: null },
    ptOptions: { type: [null, Object], default: null },
    unstyled: { type: Boolean, default: false },
    //
    hasError: Boolean,
    errorMessage: String,
    hasWhiteBackground: Boolean,
    loading: Boolean,
    withSecondaryColors: { type: Boolean, default: false },
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    OrderList
  },

  /* Methods */
  methods: {
  },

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
  <OrderList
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
    :aria-label="ariaLabel"
    :aria-labelledby="ariaLabelledby"
    :disabled="loading"
    :pt="pt"
    :ptOptions="ptOptions"
    :unstyled="unstyled"
  >
    <template #option="slotProps">
      <div>
        <span>{{ slotProps.option.name }}</span>
      </div>
    </template>
  </OrderList>
</template>

<style scoped>
</style>
