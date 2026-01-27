// Provides a PickList component. // * @version 2.4.0_843_de2eb31_2026-01-27_15:59:41
<script>
import PickList from 'primevue/picklist';

/*
Usage:

<SAPickList
 	:modelValue="enterModelValueHere"
 	:dataKey="id"
 	:hasWhiteBackground="false"
 	:showSourceHeader="true"
 	:showSourceControls="false"
 	:showTargetHeader="true"
 	:showTargetControls="false"
 	:withSecondaryColors="false"
 	@update:modelValue="() => handleClick(false)">
		<template #sourceheader>
			Available
		</template>
		<template #targetheader>
			Assigned
		</template>
		<template #option="slotProps">
			{{ slotProps.item.name }}
		</template>
</SAPickList>
*/

export default {
  // Name of the component.
  name: 'SAPickList',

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
      theErrorMessage: 'required'
    };
  },

  /* Props */
  props: {
    /**
     * The props below are used for labels mainly but also for styling
     * outlines and float labels on both white and dark background.
     */
    fieldID: {type: String, default: ''},
    hasWhiteBackground: {type: Boolean, default: false},
    label: {type: String, default: ''},
    loading: Boolean,
    showSourceHeader: {type: Boolean, default: true},
    sourceHeader: {type: String, default: 'Available'},
    showTargetHeader: {type: Boolean, default: true},
    targetHeader: {type: String, default: 'Selected'},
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
    modelValue: {
      type: Array,
      default: () => [[], []], // Two-dimensional array: [sourceItems, targetItems]
      validator(value) {
        return Array.isArray(value) && value.length === 2 && Array.isArray(value[0]) && Array.isArray(value[1]);
      }
    },
    moveAllToTargetProps: {type: [null, Object], default: null},
    moveAllToSourceProps: {type: [null, Object], default: null},
    moveBottomButtonProps: {type: [null, Object], default: null},
    moveDownButtonProps: {type: [null, Object], default: null},
    moveTopButtonProps: {type: [null, Object], default: null},
    moveToSourceProps: {type: [null, Object], default: null},
    moveToTargetProps: {type: [null, Object], default: null},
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
    selection: {
      type: Array,
      default: () => [[], []], // Two-dimensional array: [sourceItems, targetItems]
      validator(value) {
        return Array.isArray(value) && value.length === 2 && Array.isArray(value[0]) && Array.isArray(value[1]);
      }
    },
    showSourceControls: {type: Boolean, default: true},
    showTargetControls: {type: Boolean, default: true},
    striped: {type: Boolean, default: false},
    tabindex: {type: [null, String, Number], default: null},
    unstyled: {type: Boolean, default: false}
  },

  /* Emits */
  emits: ['update:model-value'],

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
      this.theValue = newValue;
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
    :button-props="{class: this.withSecondaryColors ? 'p-button-secondary' : ''}"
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
    :pt="mergedPt"
    :ptOptions="ptOptions"
    :show-source-controls="showSourceControls"
    :show-target-controls="showTargetControls"
    :unstyled="unstyled"
    @update:modelValue="this.$emit('update:model-value', $event)">
    <template
      v-if="showSourceHeader"
      #sourceheader>
      <slot name="sourceheader"></slot>
    </template>
    <template
      v-if="showTargetHeader"
      #targetheader>
      <slot name="targetheader"></slot>
    </template>
    <template
      v-if="$slots.option"
      #option="slotProps">
      <slot
        name="option"
        v-bind="slotProps"></slot>
    </template>
  </PickList>
</template>

<style scoped></style>
