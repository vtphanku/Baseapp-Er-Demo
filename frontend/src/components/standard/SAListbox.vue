// Provides a Listbox component. // * @version 2.4.0_841_2180e38_2026-01-27_15:19:13
<script>
import Listbox from 'primevue/listbox';

/*
Usage:

<SAListbox
 	:modelValue="enterModelValueHere"
 	:options="options"
 	optionLabel="optionLabelHere"
 	optionValue="optionValueHere"
 	:fieldID="someFieldIdHere"
 	:hasWhiteBackground="false"
 	:hasError="false"
 	@update:modelValue="enterModelValueHere = $event"
/>
*/

export default {
  // Name of the component.
  name: 'SAListbox',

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
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background.
     */
    errorMessage: {type: String, default: 'An error occurred'},
    fieldID: {type: String, default: ''},
    hasError: {type: Boolean, default: false},
    hasWhiteBackground: {type: Boolean, default: false},
    label: {type: String, default: ''},
    maxWidth: {type: Boolean, default: false},
    loading: {type: Boolean, default: false},
    /**
     * The props below are used for the Listbox component.
     */
    ariaLabel: {type: [null, String], default: null},
    ariaLabelledby: {type: [null, String], default: null},
    dataKey: {type: [null, String], default: null},
    disabled: {type: Boolean, default: false},
    filter: {type: Boolean, default: false},
    filterFields: {type: [null, Array], default: null},
    filterLocale: {type: [null, String], default: null},
    filterMatchMode: {type: [null, String], default: 'contains'},
    filterPlaceholder: {type: [null, String], default: null},
    listStyle: {type: [null, String], default: null},
    metaKeySelection: {type: Boolean, default: false},
    modelValue: {type: [null, String], default: null},
    multiple: {type: Boolean, default: false},
    name: String,
    optionDisabled: {type: [String, Function], default: null},
    optionGroupChildren: {type: [String, Function, null], default: null},
    optionGroupLabel: {type: [String, Function, null], default: null},
    optionLabel: {type: [String, Function], default: 'label'},
    optionValue: {type: [String, Function], default: 'value'},
    options: {type: Array, required: true},
    pt: {
      type: [null, Object],
      default: () => {
        return {};
      }
    },
    ptOptions: {type: [null, Object], default: null},
    scrollHeight: {type: String, default: '14rem'},
    /** Minimum height for scroll area when using Listbox especially when there are no items in the list */
    scrollHeightMinForPT: {type: [null, String], default: '200px'},
    striped: {type: Boolean, default: false},
    tabIndex: {type: [null, Number], default: 1}
  },

  /* Emits */
  emits: ['update:is-error', 'update:model-value'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    Listbox
  },

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (this.maxWidth) classes += ' max_width';
      if (!this.hasWhiteBackground) {
        classes += ' dark';
      }
      if (this.hasError) classes += ' p-invalid';
      return classes;
    },
    /**
     * Resets the error state.
     */
    resetError() {
      this.isError = false;
      this.$emit('update:is-error');
    }
  },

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
     * Watches for the changes in the hasError prop.
     * @param newValue The new value.
     */
    hasError(newValue) {
      this.isError = newValue;
      this.theErrorMessage = this.$props.errorMessage;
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
        listContainer: {
          style: `min-height: ${this.scrollHeightMinForPT}`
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
  <Listbox
    v-model="theValue"
    :aria-label="ariaLabel"
    :aria-labelledby="ariaLabelledby"
    :class="this.getClasses()"
    :data-key="dataKey"
    :disabled="loading || disabled"
    :invalid="isError"
    :filter="filter"
    :filter-placeholder="filterPlaceholder"
    :filter-match-mode="filterMatchMode"
    :filter-fields="filterFields"
    :list-style="listStyle"
    :multiple="multiple"
    :name="name"
    :optionDisabled="optionDisabled"
    :optionGroupChildren="optionGroupChildren"
    :optionGroupLabel="optionGroupLabel"
    :optionLabel="optionLabel"
    :optionValue="optionValue"
    :options="options"
    :pt="mergedPt"
    :ptOptions="ptOptions"
    :scroll-height="scrollHeight"
    :striped="striped"
    :tabindex="tabIndex"
    @blur="this.$emit('update:validate', $event.target.value)"
    @focus="this.resetError()"
    @update:modelValue="this.$emit('update:model-value', $event)">
    <template
      v-if="$slots.option"
      #option="slotProps">
      <slot
        name="option"
        v-bind="slotProps"></slot>
    </template>
  </Listbox>
  <small
    v-if="isError"
    class="p-error">
    {{ theErrorMessage }}
  </small>
</template>

<style scoped>
/*noinspection CssUnusedSymbol*/
.max_width {
  width: 100%;
}
/*noinspection CssUnusedSymbol*/
.p-listbox.p-invalid {
  outline: 3px dotted red;
  outline-offset: 3px;
  margin-bottom: 0.8rem;
}
</style>
