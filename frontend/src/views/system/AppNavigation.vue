// Provides the navigation component // @version 2.3.1_615_c56c573_2025-08-15_16:19:45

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
        onclick="javascript:foldAction(this);"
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
      <li class="nav-item">
        <router-link
          to="/"
          v-on:click="closeNavigation">
          Home
        </router-link>
      </li>
      <li
        class="nav-item"
        v-if="this.AppState.currentUser.hasPermission('admin.users.manage')">
        <router-link
          to="/manageusers"
          v-on:click="closeNavigation">
          Manage Users
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/manageusergroups"
          v-on:click="closeNavigation">
          Manage User Groups
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/datatablebasicexample"
          v-on:click="closeNavigation">
          Data Table Basic Example
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/datatableadvancedexample"
          v-on:click="closeNavigation">
          Data Table Advanced Example
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/datatabledynamiccolumnsexample"
          v-on:click="closeNavigation">
          Data Table Dynamic Columns Example
        </router-link>
      </li>
      <li
        class="nav-item"
        v-if="this.AppState.currentUser.hasPermission('user.file.upload')">
        <router-link
          to="/FileUpload"
          v-on:click="closeNavigation">
          File Upload
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/fontawesome"
          v-on:click="closeNavigation">
          Font Awesome
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/wysiwyg"
          v-on:click="closeNavigation">
          WYSIWYG
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/fullcalendar"
          v-on:click="closeNavigation">
          Full Calendar
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/applicationconfigurations"
          v-on:click="closeNavigation">
          Application Configurations
        </router-link>
      </li>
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
        onclick="javascript:foldAction(this);"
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
      <li class="nav-item">
        <router-link
          to="/SAAccordion"
          v-on:click="closeNavigation">
          Accordion
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAButton"
          v-on:click="closeNavigation">
          Button
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SACard"
          v-on:click="closeNavigation">
          Card
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SACheckbox"
          v-on:click="closeNavigation">
          Checkbox
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAConfirmDialog"
          v-on:click="closeNavigation">
          ConfirmDialog
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAConfirmPopup"
          v-on:click="closeNavigation">
          ConfirmPopup
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SADataTable"
          v-on:click="closeNavigation">
          DataTable
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SADatePicker"
          v-on:click="closeNavigation">
          Date Picker
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SADialog"
          v-on:click="closeNavigation">
          Dialog
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAEditor"
          v-on:click="closeNavigation">
          Editor
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAFileUpload"
          v-on:click="closeNavigation">
          File Upload
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAForm"
          v-on:click="closeNavigation">
          Form
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAHokieID"
          v-on:click="closeNavigation">
          Hokie ID
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAIconField"
          v-on:click="closeNavigation">
          IconField
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAInputMask"
          v-on:click="closeNavigation">
          Input Mask
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAInputText"
          v-on:click="closeNavigation">
          InputText
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAInputNumber"
          v-on:click="closeNavigation">
          InputNumber
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAListbox"
          v-on:click="closeNavigation">
          Listbox
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAMessage"
          v-on:click="closeNavigation">
          Message
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAMultiSelect"
          v-on:click="closeNavigation">
          MultiSelect
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAOrderList"
          v-on:click="closeNavigation">
          OrderList
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAPaginator"
          v-on:click="closeNavigation">
          Paginator
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAPanel"
          v-on:click="closeNavigation">
          Panel
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAPassword"
          v-on:click="closeNavigation">
          Password
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAPickList"
          v-on:click="closeNavigation">
          PickList
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SARadioButton"
          v-on:click="closeNavigation">
          RadioButton
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SARouterLink"
          v-on:click="closeNavigation">
          Router Link
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SASelect"
          v-on:click="closeNavigation">
          Select
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SASelectButton"
          v-on:click="closeNavigation">
          SelectButton
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAYesNoSelectButton"
          v-on:click="closeNavigation">
          Yes/No SelectButton
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SATabs"
          v-on:click="closeNavigation">
          Tabs
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SATextarea"
          v-on:click="closeNavigation">
          Textarea
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAToast"
          v-on:click="closeNavigation">
          Toast
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAUSPhoneNumber"
          v-on:click="closeNavigation">
          US Phone Number
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          to="/SAUSStateSelect"
          v-on:click="closeNavigation">
          US State Select
        </router-link>
      </li>
    </ul>
  </li>

  <!-- Single menu item example -->
  <li class="nav-item">
    <div class="link-wrapper">
      <a
        href="#"
        tabindex="-1"
        >Single Menu Item</a
      >
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/"
        v-on:click="closeNavigation">
        Home
      </router-link>
    </div>
  </li>
  <li
    class="nav-item"
    v-if="this.AppState.currentUser.hasPermission('admin.users.manage')">
    <div class="link-wrapper">
      <router-link
        to="/manageusers"
        v-on:click="closeNavigation">
        Manage Users
      </router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/manageusergroups"
        v-on:click="closeNavigation">
        Manage User Groups
      </router-link>
    </div>
  </li>
  <li
    class="nav-item"
    v-if="this.AppState.currentUser.hasPermission('user.file.upload')">
    <div class="link-wrapper">
      <router-link
        to="/FileUpload"
        v-on:click="closeNavigation">
        File Upload
      </router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/datatablebasicexample"
        v-on:click="closeNavigation">
        Data Table Basic Example
      </router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/datatabledynamiccolumnsexample"
        v-on:click="closeNavigation">
        Data Table Dynamic Columns Example
      </router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/fontawesome"
        v-on:click="closeNavigation">
        Font Awesome
      </router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/wysiwyg"
        v-on:click="closeNavigation">
        WYSIWYG
      </router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/fullcalendar"
        v-on:click="closeNavigation">
        Full Calendar
      </router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link
        to="/applicationconfigurations"
        v-on:click="closeNavigation">
        Application Configurations
      </router-link>
    </div>
  </li>
</template>

<script>
import {AppState} from '@/state/AppState'

export default {
  name: 'AppNavigation',
  created() {},
  data() {
    return {
      AppState
    }
  },
  methods: {
    closeNavigation() {
      window.navToggle()
    }
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style></style>
