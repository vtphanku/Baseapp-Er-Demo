// Provides the RouterLink component for use as internal or external links. // @version 2.3.1_802_f1ed596_2025-12-09_13:03:15
2.3.1_797_9553dad_2025-12-04_10:11:23

<script>
import {getUID} from '@/composables/CI4Converters.js';
import {AppState} from '@/state/AppState.js';

/*
Usage:

<SARouterLink
  :label="hasLabel ? severityOption.name : ''"
  :severity="severityOption.id"
  :hasWhiteBackground="true"
  :icon="hasIcon ? (openInNewTab ? 'pi pi-external-link' : 'pi pi-link') : ''"
  :iconPos="iconPosition"
  to="/SARouterLink"
  :onClick="handleButtonClick" />
*/

export default {
  // Name of the component.
  name: 'SARouterLink',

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
      isFocused: false,
      AppState
    };
  },

  /* Props */
  props: {
    /**
     * The props below are used for error messages and labels mainly
     * but also for styling outlines and float labels on both white
     * and dark background. Included any other custom properties.
     */
    fieldID: {type: String, default: ''},
    hasWhiteBackground: {type: Boolean, default: false},
    label: {type: String, default: ''},
    openInNewTab: {type: Boolean, default: false},
    /**
     * Custom props for router-link.
     */
    customClass: {type: [String], default: null},
    customStyle: {type: Object, default: null},
    disabled: {type: [Boolean, null], default: null},
    fullWidth: {type: Boolean, default: false},
    icon: {type: String, default: null},
    iconPos: {type: String, default: 'left'},
    loading: {type: Boolean, default: false},
    onClick: {
      type: Function,
      default: () => {}
    },
    severity: {type: String, default: 'primary'},
    to: {type: [String, Object], default: '/'}
  },

  /* Emits */
  emits: ['click'],

  /* Directives */
  directives: {},

  /* Components */
  components: {},

  /* Methods */
  methods: {
    /**
     * Returns the classes for the button.
     * @returns {string}
     */
    getClasses() {
      let classes = '';
      if (!this.fullWidth) classes += ' sa-router-link-width';
      if (this.hasWhiteBackground) {
        classes += ' sa-router-link-white';
      } else {
        classes += ' sa-router-link-dark';
      }
      if (this.disabled) {
        classes += ' disabled-router-link';
      }
      if (this.customClass) classes += ` ${this.customClass}`;
      return classes.trim(); // Ensure no leading/trailing spaces
    },
    /**
     * Adjusts the icon position based on the iconPos prop.
     */
    adjustIconPos(iconPos) {
      let classes = '';
      if (iconPos === 'top') {
        classes += ' icon_pos_top';
      } else if (iconPos === 'bottom') {
        classes += ' icon_pos_bottom';
      } else if (iconPos === 'left') {
        classes += ' icon_pos_left';
      } else if (iconPos === 'right') {
        classes += ' icon_pos_right';
      }
      return classes;
    },
    /**
     * Returns styles for the link.
     */
    getDisabledLinkStyles() {
      if (!this.disabled) {
        return {
          pointerEvents: 'auto',
          opacity: 1
        };
      }
      return {
        pointerEvents: 'none',
        opacity: 'var(--p-disabled-opacity)'
      };
    },
    /**
     * Handles focus event.
     */
    handleFocus() {
      this.isFocused = true;
    },
    /**
     * Handles blur event.
     */
    handleBlur() {
      this.isFocused = false;
    }
  },

  /** Watch **/
  watch: {}
};
</script>

<template>
  <RouterLink
    v-slot="{href}"
    :to="to"
    custom>
    <a
      :id="theFieldID"
      :href="AppState.baseUrl.url + href"
      @click="onClick"
      @focus="handleFocus"
      @blur="handleBlur"
      :target="openInNewTab ? '_blank' : '_self'"
      v-bind="openInNewTab ? {rel: 'noopener noreferrer'} : {}"
      :class="[
        'btn',
        `btn-${severity}`,
        'sa-router-link',
        'align-items-center',
        'justify-content-center',
        this.getClasses(),
        `${this.adjustIconPos(iconPos)}`
      ]"
      :style="Object.assign({}, getDisabledLinkStyles(), customStyle ? {...customStyle} : {})">
      <i
        v-if="icon"
        :class="icon" />
      <span
        v-if="loading"
        class="pi pi-spin pi-spinner" />
      <span v-if="label">{{ label }}</span>
    </a>
  </RouterLink>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>
.sa-router-link {
  display: flex;
  flex-direction: row;
  gap: 0.8rem;
}

/*noinspection CssUnusedSymbol*/
.sa-router-link-width {
  width: 100%;
  max-width: 300px;
}

/*noinspection CssUnusedSymbol*/
.sa-router-link-dark {
  outline-color: var(--vt-white);
}
/*noinspection CssUnusedSymbol*/
.sa-router-link-dark:focus-visible,
.sa-router-link-dark:focus-within {
  outline: 2px dashed var(--vt-white);
  outline-offset: 3px;
}
/*noinspection CssUnusedSymbol*/
.sa-router-link-white {
  outline-color: var(--vt-impactOrange-9s) !important;
}
/*noinspection CssUnusedSymbol*/
.sa-router-link-white:focus-visible,
.sa-router-link-white:focus-within {
  outline: 2px dashed var(--vt-impactOrange-9s);
  outline-offset: 3px;
}

/*noinspection CssUnusedSymbol*/
.disabled-router-link {
  pointer-events: none;
  opacity: 0.5;
}

/*noinspection CssUnusedSymbol*/
.icon_pos_top {
  flex-direction: column;
}

/*noinspection CssUnusedSymbol*/
.icon_pos_bottom {
  flex-direction: column-reverse;
}

/*noinspection CssUnusedSymbol*/
.icon_pos_left {
  flex-direction: row;
}

/*noinspection CssUnusedSymbol*/
.icon_pos_right {
  flex-direction: row-reverse;
}
</style>
