// Provides an example of how to handle forms within Vue. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25

<script>
import {library} from '@fortawesome/fontawesome-svg-core';
import {faCalendar, faPenToSquare, faTrashCan} from '@fortawesome/free-regular-svg-icons';
import {
  faAndroid,
  faChrome,
  faEdge,
  faFacebook,
  faFirefox,
  faInstagram,
  faSnapchat,
  faTwitter
} from '@fortawesome/free-brands-svg-icons';
import {faMagnifyingGlass} from '@fortawesome/free-solid-svg-icons';
import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome';
import PageTitle from '@/components/PageTitle.vue';
import PageTitleManager from '@/composables/PageTitleManager.js';

library.add(
  faTrashCan,
  faPenToSquare,
  faCalendar,
  faChrome,
  faFirefox,
  faEdge,
  faAndroid,
  faFacebook,
  faSnapchat,
  faTwitter,
  faInstagram,
  faMagnifyingGlass
);

export default {
  // Name of the component.
  name: 'FontAwesome',
  computed: {},
  usersService: null,
  confirm: null,
  toast: null,
  // Registering the other components used in this component.
  components: {
    FontAwesomeIcon
  },
  // Setting up data points for this component.
  data() {
    return {
      pageTitle: 'Font Awesome'
    };
  },
  setup() {},
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  // Methods available in this component.
  methods: {},
  // Mounting actions.
  mounted() {}
};
</script>

<template>
  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-3">
        <FontAwesomeIcon :icon="['far', 'trash-can']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['far', 'pen-to-square']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['far', 'calendar']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'chrome']"></FontAwesomeIcon>
      </div>
    </div>
    <div class="row">
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'firefox']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'edge']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'android']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'facebook']"></FontAwesomeIcon>
      </div>
    </div>
    <div class="row">
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'snapchat']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'twitter']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['fab', 'instagram']"></FontAwesomeIcon>
      </div>
      <div class="col-3">
        <FontAwesomeIcon :icon="['fas', 'magnifying-glass']"></FontAwesomeIcon>
      </div>
    </div>
  </section>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped></style>
