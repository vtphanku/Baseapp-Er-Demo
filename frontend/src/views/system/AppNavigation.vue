// Provides the navigation component // @version 2.4.0_861_23b1e7b_2026-02-23_15:00:54

<script>
import {AppState} from '@/state/AppState';
import AppNavigationRouterLink from '@/components/standard/AppNavigationRouterLink.vue';

export default {
  name: 'AppNavigation',
  components: {AppNavigationRouterLink},
  created() {},
  data() {
    return {
      AppState,
      mainNavigationItems: [
        {label: 'Home', to: '/'},
        {label: 'Manage Users', to: '/manageusers', permission: 'admin.users.manage'},
        {label: 'Manage User Groups', to: '/manageusergroups'},
        {label: 'File Upload', to: '/FileUpload', permission: 'user.file.upload'},
        {label: 'Font Awesome', to: '/fontawesome'},
        {label: 'Full Calendar', to: '/fullcalendar'},
        {label: 'Application Configurations', to: '/applicationconfigurations'}
      ],
      componentNavigationItems: [
        {label: 'Accordion', to: '/SAAccordion'},
        {label: 'Autocomplete', to: '/SAAutocomplete'},
        {label: 'Button', to: '/SAButton'},
        {label: 'Card', to: '/SACard'},
        {label: 'Checkbox', to: '/SACheckbox'},
        {label: 'ConfirmDialog', to: '/SAConfirmDialog'},
        {label: 'ConfirmPopup', to: '/SAConfirmPopup'},
        {label: 'DataTable', to: '/SADataTable'},
        {label: 'Date Picker', to: '/SADatePicker'},
        {label: 'Dialog', to: '/SADialog'},
        {label: 'Editor', to: '/SAEditor'},
        {label: 'File Upload', to: '/SAFileUpload'},
        {label: 'Form', to: '/SAForm'},
        {label: 'Hokie ID', to: '/SAHokieID'},
        {label: 'IconField', to: '/SAIconField'},
        {label: 'Input Mask', to: '/SAInputMask'},
        {label: 'InputText', to: '/SAInputText'},
        {label: 'InputNumber', to: '/SAInputNumber'},
        {label: 'Listbox', to: '/SAListbox'},
        {label: 'Message', to: '/SAMessage'},
        {label: 'MultiSelect', to: '/SAMultiSelect'},
        {label: 'OrderList', to: '/SAOrderList'},
        {label: 'Paginator', to: '/SAPaginator'},
        {label: 'Panel', to: '/SAPanel'},
        {label: 'Password', to: '/SAPassword'},
        {label: 'PickList', to: '/SAPickList'},
        {label: 'RadioButton', to: '/SARadioButton'},
        {label: 'Responsive Table', to: '/SAResponsiveTable'},
        {label: 'Router Link', to: '/SARouterLink'},
        {label: 'Select', to: '/SASelect'},
        {label: 'SelectButton', to: '/SASelectButton'},
        {label: 'Yes/No SelectButton', to: '/SAYesNoSelectButton'},
        {label: 'Stepper', to: '/SAStepper'},
        {label: 'Tabs', to: '/SATabs'},
        {label: 'Textarea', to: '/SATextarea'},
        {label: 'Toast', to: '/SAToast'},
        {label: 'US Phone Number', to: '/SAUSPhoneNumber'},
        {label: 'US State Select', to: '/SAUSStateSelect'}
      ]
    };
  },
  methods: {
    /**
     * Closes the navigation menu.
     * @returns {void} No return value.
     */
    closeNavigation() {
      window.navToggle();
    },
    /**
     * Checks if the current user has the specified permission.
     * @param permission {string} The permission to check for the current user.
     * @returns {boolean|*} True if the user has the specified permission, false otherwise.
     */
    hasPermission(permission) {
      return this.AppState.currentUser.hasPermission(permission);
    }
  }
};
</script>
<template>
  <!-- Menu item with children example -->
  <li class="nav-item has-submenu">
    <div class="link-wrapper">
      <a
        href="#"
        class=""
        tabindex="-1">
        SPA Examples
      </a>
      <button
        tabindex="-1"
        class="fold-icon"
        onclick="foldAction(this);"
        aria-expanded="false"
        aria-label="About Submenu Toggle"
        aria-controls="about_submenu">
        <span
          class="far fa-times"
          focusable="false"></span>

        <!-- !!!!!!!!!!!! -->
        <!-- update "menu item" to be the name of the container link above -->
        <span class="sr-only">Menu item with children Submenu Toggle</span>
        <!-- update "menu item" to be the name of the container link above -->
        <!-- !!!!!!!!!!!! -->
      </button>
    </div>
    <ul
      class="submenu"
      id="about_submenu"
      aria-label="About Submenu">
      <template
        v-for="item in mainNavigationItems"
        :key="item.label">
        <AppNavigationRouterLink
          v-if="!item.permission || hasPermission(item.permission)"
          :closeNavigation="closeNavigation"
          :title="item.label"
          :to="item.to" />
      </template>
    </ul>
  </li>
  <li class="nav-item has-submenu">
    <div class="link-wrapper">
      <a
        href="#"
        class=""
        tabindex="-1">
        Components
      </a>
      <button
        tabindex="-1"
        class="fold-icon"
        onclick="foldAction(this);"
        aria-expanded="false"
        aria-label="Components"
        aria-controls="components_submenu">
        <span
          class="far fa-times"
          focusable="false"></span>

        <!-- !!!!!!!!!!!! -->
        <!-- update "menu item" to be the name of the container link above -->
        <span class="sr-only">Menu item with children Submenu Toggle</span>
        <!-- update "menu item" to be the name of the container link above -->
        <!-- !!!!!!!!!!!! -->
      </button>
    </div>
    <ul
      class="submenu"
      id="components_submenu"
      aria-label="Components Submenu">
      <template
        v-for="item in componentNavigationItems"
        :key="item.label">
        <AppNavigationRouterLink
          :closeNavigation="closeNavigation"
          :title="item.label"
          :to="item.to" />
      </template>
    </ul>
  </li>

  <!-- Single menu item example -->
  <template
    v-for="item in mainNavigationItems"
    :key="item.label">
    <AppNavigationRouterLink
      v-if="!item.permission || hasPermission(item.permission)"
      :closeNavigation="closeNavigation"
      :title="item.label"
      :to="item.to"
      :isSingleItemEntry="true" />
  </template>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style></style>
