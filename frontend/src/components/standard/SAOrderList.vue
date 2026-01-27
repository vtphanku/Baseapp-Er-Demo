// Provides an OrderList component. // * @version 2.4.0_841_2180e38_2026-01-27_15:19:13
<script>
import OrderList from 'primevue/orderlist';

/*
Usage:

<SAOrderList
 	:modelValue="enterModelValueHere"
 	:dataKey="id"
 	:hasWhiteBackground="false"
 	:hasError="undefined"
/>
*/

export default {
  // Name of the component.
  name: 'SAOrderList',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    if (this.errorMessage) this.theErrorMessage = this.errorMessage;
    if (this.modelValue) this.theValue = this.modelValue;
    this.isError = this.hasError;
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
        {name: 'New York', id: 'NY'},
        {name: 'Rome', id: 'RM'},
        {name: 'London', id: 'LDN'},
        {name: 'Istanbul', id: 'IST'},
        {name: 'Paris', id: 'PRS'}
      ]
    };
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: {type: String, default: 'An error occurred'},
    fieldID: {type: String, default: ''},
    hasError: {type: Boolean, default: false},
    hasWhiteBackground: {type: Boolean, default: false},
    label: {type: String, default: ''},
    loading: Boolean,
    withSecondaryColors: {type: Boolean, default: false},
    /**
     * The props below are used for the listbox component.
     */
    ariaLabel: {type: [null, String], default: null},
    ariaLabelledby: {type: [null, String], default: null},
    autoOptionFocus: {type: Boolean, default: true},
    breakpoint: {type: [null, String], default: '960px'},
    buttonProps: {type: [null, Object], default: null},
    dataKey: {type: [null, String], default: null},
    focusOnHover: {type: Boolean, default: true},
    listStyle: {type: [null, String], default: null},
    metaKeySelection: {type: Boolean, default: false},
    modelValue: {type: [null, Array], default: null},
    moveBottomButtonProps: {type: [null, Object], default: null},
    moveDownButtonProps: {type: [null, Object], default: null},
    moveTopButtonProps: {type: [null, Object], default: null},
    moveUpButtonProps: {type: [null, Object], default: null},
    pt: {
      type: [null, Object],
      default: () => {
        return {};
      }
    },
    ptOptions: {type: [null, Object], default: null},
    responsive: {type: Boolean, default: true},
    scrollHeight: {type: String, default: '14rem'},
    /** Minimum height for scroll area when using PickList especially when there are no items in the list */
    scrollHeightMinForPT: {type: [null, String], default: '200px'},
    selection: {type: [null, Array], default: null},
    striped: {type: Boolean, default: false},
    tabindex: {type: [null, String, Number], default: null},
    unstyled: {type: Boolean, default: false}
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
  methods: {},

  /** Watch **/
  watch: {
    /**
     * Watches for updates to the model value prop.
     * @param newValue The new value.
     */
    modelValue(newValue) {
      this.theValue = newValue;
    },

    /**
     * Watches for the changes in the has error prop.
     * @param newVal
     */
    hasError(newVal) {
      this.isError = newVal;
    }
  },
  /* Computed */
  computed: {
    /**
     * Merges internal passthrough properties with external ones.
     * @returns {Object} The merged passthrough properties.
     */
    mergedPt() {
      const internalPt = {
        // Define your internal default passthrough properties here
        // Example: sourceList: { class: 'custom-source-list' }
        pcListbox: {
          listContainer: {
            style: `min-height: ${this.scrollHeightMinForPT}`
          }
        }
      };

      return {
        ...internalPt,
        ...this.pt
      };
    }
  }
};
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
    :button-props="{class: this.withSecondaryColors ? 'btn-secondary' : ''}"
    :move-up-button-props="moveUpButtonProps"
    :move-top-button-props="moveTopButtonProps"
    :move-down-button-props="moveDownButtonProps"
    :move-bottom-button-props="moveBottomButtonProps"
    :aria-label="ariaLabel"
    :aria-labelledby="ariaLabelledby"
    :disabled="loading"
    :pt="mergedPt"
    :ptOptions="ptOptions"
    :unstyled="unstyled">
    <template #option="slotProps">
      <div>
        <span>{{ slotProps.option.name }}</span>
      </div>
    </template>
  </OrderList>
</template>

<style scoped></style>
