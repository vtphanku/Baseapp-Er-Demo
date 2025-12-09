// Provides a Dialog. // * @version 2.3.1_802_f1ed596_2025-12-09_13:03:15
<script>
import {getUID} from '@/composables/CI4Converters.js';
import PVDialog from 'primevue/dialog';

/*
Usage:

<SADialog
	:visible="showDialog"
	:fieldID="'enterUniqueIDHere'"
	header="enterHeaderHere"
	@update:visible="enterEventHandlerHere"
>
	<div class="container-fluid text-white p-4">
		<div class="row">
			<div class="col-12">
				<h2>Dialog 1</h2>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<p>
					This is a sample dialog. You can add any content you want here.
				</p>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<SAButton
					label="Yes"
					buttonType="button"
					severity="primary"
					:fullWidth="false"
					:hasWhiteBackground="false"
					:onClick="handleClickSuccess1"
					ariaLabel="Yes"
					custom-style="width: 150px;"
				/>
			</div>
		</div>
	</div>
</SADialog>
*/

export default {
  // Name of the component.
  name: 'SADialog',

  /** Setup **/
  setup() {},

  /** Created **/
  created() {
    this.theFieldID = this.fieldID ? this.fieldID : getUID();
  },

  /** Mounted **/
  mounted() {},

  /** Data **/
  data() {
    return {
      theFieldID: '',
      theLabel: 'Text Label',
      theValue: false,
      isError: false,
      theErrorMessage: ''
    };
  },

  /* Props */
  props: {
    /**
     * The following props come directly from the Dialog component in PrimeVue.
     */
    header: {type: String, default: null},
    footer: {type: String, default: null},
    visible: {type: Boolean, default: false},
    modal: {type: Boolean, default: false},
    contentStyle: {type: String, default: null},
    contentClass: {type: String, default: null},
    closable: {type: Boolean, default: true},
    dismissibleMask: {type: Boolean, default: false},
    closeOnEscape: {type: Boolean, default: true},
    showHeader: {type: Boolean, default: true},
    blockScroll: {type: Boolean, default: false},
    baseZIndex: {type: Number, default: 0},
    autoZIndex: {type: Boolean, default: true},
    position: {type: String, default: 'center'},
    maximizable: {type: Boolean, default: false},
    breakpoints: {type: Object, default: null},
    draggable: {type: Boolean, default: true},
    keepInViewport: {type: Boolean, default: true},
    minX: {type: Number, default: 0},
    minY: {type: Number, default: 0},
    appendTo: {type: String, default: 'body'},
    style: {type: String, default: null},
    closeIcon: {type: String, default: null},
    maximizeIcon: {type: String, default: null},
    minimizeIcon: {type: String, default: null},
    closeButtonProps: {type: Object, default: null},
    maximizeButtonProps: {type: Object, default: null},
    dt: {type: String, default: null},
    pt: {type: [null, Object], default: null},
    ptOptions: {type: [null, Object], default: null},
    unstyled: {type: Boolean, default: false}
  },

  /* Emits */
  emits: ['update:visible'],

  /* Directives */
  directives: {},

  /* Components */
  components: {
    PVDialog
  },

  /* Methods */
  methods: {},

  /** Watch **/
  watch: {
    visible(newValue) {
      this.theValue = newValue;
    }
  }
};
</script>

<template>
  <PVDialog
    :id="theFieldID"
    v-bind="$props"
    v-model:visible="theValue"
    @after-hide="this.$emit('after-hide')"
    @update:visible="this.$emit('update:visible', $event)">
    <template
      v-if="$slots.header"
      #header>
      <slot name="header"></slot>
    </template>
    <slot></slot>
    <template
      v-if="$slots.footer"
      #footer>
      <slot name="footer"></slot>
    </template>
  </PVDialog>
</template>

<style scoped></style>
