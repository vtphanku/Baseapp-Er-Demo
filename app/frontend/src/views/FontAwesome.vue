/**
* Provides an example of how to handle forms within Vue.
* @author Joseph Pahl - phanku@vt.edu
* @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
*/

<template>
  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h1>Font Awesome</h1>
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

<script>
import {library} from "@fortawesome/fontawesome-svg-core";
import {faTrashCan, faPenToSquare, faCalendar} from "@fortawesome/free-regular-svg-icons";
import {
  faChrome,
  faFirefox,
  faEdge,
  faAndroid,
  faFacebook,
  faSnapchat,
  faTwitter,
  faInstagram,
} from "@fortawesome/free-brands-svg-icons";
import {faMagnifyingGlass} from "@fortawesome/free-solid-svg-icons";
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
import PageTitleManager from "@/composables/PageTitleManager";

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
  usersService: null,
  confirm: null,
  toast: null,
  // Registering the other components used in this component.
  components: {
    FontAwesomeIcon,
  },
  // Setting up data points for this component.
  data() {
    return {
      pageTitle: "Font Awesome"
    };
  },
  setup() {
  },
  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },
  // Methods available in this component.
  methods: {},
  // Mounting actions.
  mounted() {
  }
}
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style lang="scss" scoped>
@import "../assets/scss/hr";

h1 {
  @extend %hr_bottom_1_black;
  margin-bottom: 10px;
}
</style>
