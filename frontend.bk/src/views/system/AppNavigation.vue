/**
* Provides the navigation component
* @author Joseph Pahl phanku@vt.edu
* @version 1.5.2_194_522564f_2024-04-24_11:58:18
* @todo Add use of the AppStore object. The global state management.
* @todo Determine protocol for how to handle permissions in this component.
* @todo Determine overall quick solution for SSO login process.
*/

<template>
  <!-- Menu item with children example -->
  <li class="nav-item has-submenu">
    <div class="link-wrapper">
      <a href="#" class="" tabindex="-1">SPA Examples</a>
      <button tabindex="-1" class="fold-icon" onclick="javascript:foldAction(this);" aria-expanded="false" aria-label="About Submenu Toggle" aria-controls="about_submenu">
        <span class="far fa-times" focusable="false"></span>

        <!-- !!!!!!!!!!!! -->
        <!-- update "menu item" to be the name of the container link above -->
        <span class="sr-only">Menu item with children Submenu Toggle</span>
        <!-- update "menu item" to be the name of the container link above -->
        <!-- !!!!!!!!!!!! -->
      </button>
    </div>
    <ul class="submenu" id="about_submenu" aria-label="About Submenu">
      <li class="nav-item">
        <router-link to="/" v-on:click="closeNavigation">Home</router-link>
      </li>
      <li class="nav-item" v-if="this.AppState.currentUser.hasPermission('admin.users.manage')">
        <router-link to="/ManageUsers" v-on:click="closeNavigation">Manage users</router-link>
      </li>
      <li class="nav-item" v-if="this.AppState.currentUser.hasPermission('admin.users.manage')">
        <router-link to="/ManageUserGroups" v-on:click="closeNavigation">Manage user groups</router-link>
      </li>
      <li class="nav-item">
        <router-link to="/DatatableBasicExample" v-on:click="closeNavigation">Data table basic example</router-link>
      </li>
      <li class="nav-item">
              <router-link to="/FileUploadExample" v-on:click="closeNavigation">File upload</router-link>
            </li>
      <li class="nav-item">
        <router-link to="/DatatableDynamicColumnsExample" v-on:click="closeNavigation">Data table dynamic columns example</router-link>
      </li>
      <li class="nav-item" v-if="this.AppState.currentUser.hasPermission('user.file.upload')">
        <router-link to="/FileUpload" v-on:click="closeNavigation">File upload</router-link>
      </li>
      <li class="nav-item">
        <router-link to="/FontAwesome" v-on:click="closeNavigation">Font awesome</router-link>
      </li>
      <li class="nav-item">
        <router-link to="/StepsExample" v-on:click="closeNavigation">Steps Example</router-link>
      </li>
      <li class="nav-item">
        <router-link to="/wysiwyg" v-on:click="closeNavigation">WYSIWYG</router-link>
      </li>
      <li class="nav-item">
        <router-link to="/fullcalendar" v-on:click="closeNavigation">Full calendar</router-link>
      </li>
    </ul>
  </li>

  <!-- Single menu item example -->
  <li class="nav-item"><div class="link-wrapper"><a href="#" tabindex="-1">Single menu item</a></div></li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/" v-on:click="closeNavigation">Home</router-link>
    </div>
  </li>
  <li class="nav-item" v-if="this.AppState.currentUser.hasPermission('admin.users.manage')">
    <div class="link-wrapper">
      <router-link to="/ManageUsers" v-on:click="closeNavigation">Manage users</router-link>
    </div>
  </li>
  <li class="nav-item" v-if="this.AppState.currentUser.hasPermission('admin.users.manage')">
    <div class="link-wrapper">
      <router-link to="/ManageUserGroups" v-on:click="closeNavigation">Manage user groups</router-link>
    </div>
  </li>
  <li class="nav-item" v-if="this.AppState.currentUser.hasPermission('user.file.upload')">
    <div class="link-wrapper">
      <router-link to="/FileUpload" v-on:click="closeNavigation">File upload</router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/DatatableBasicExample" v-on:click="closeNavigation">Data table basic example</router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/DatatableDynamicColumnsExample" v-on:click="closeNavigation">Data table dynamic columns example</router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/FontAwesome" v-on:click="closeNavigation">Font awesome</router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/StepsExample" v-on:click="closeNavigation">Steps Example</router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/TimelineExample" v-on:click="closeNavigation">Timeline Example</router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/wysiwyg" v-on:click="closeNavigation">WYSIWYG</router-link>
    </div>
  </li>
  <li class="nav-item">
    <div class="link-wrapper">
      <router-link to="/fullcalendar" v-on:click="closeNavigation">Full calendar</router-link>
    </div>
  </li>
</template>

<script>
import {AppState} from "@/state/AppState";

export default {
  name: 'AppNavigation',
  created() {
  },
  data() {
    return {
      AppState,
    };
  },
  methods: {
    closeNavigation() {
      window.navToggle();
    }
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style>

</style>
