// Provides code to manage the page title via SPA methods.
// @version 2.4.0_847_ea61ee6_2026-01-28_14:45:55

// Importing the on mounted callback method from Vue.
import {onMounted} from 'vue';
import sroTemplate from './pageTitleTemplates/SroTemplate.hbs';
import bcTemplate from './pageTitleTemplates/BcTemplate.hbs';
import ptTemplate from './pageTitleTemplates/PtTemplate.hbs';

/**
 * Handles the page title for the application.
 */
export default class PageTitleManager {
  siteName = '';
  URL = '';
  pageTitle = '';

  /**
   * Constructor
   * @param pageTitle
   */
  constructor(pageTitle) {
    this.pageTitle = pageTitle;
    this.URL = window.location.href;
    this.siteName = document.querySelector('#site_name').title;

    onMounted(() => {
      this.updatePageTitle();
      this.updateBreadCrumb();
      this.updateSroPageTitle();
    });
  }

  /**
   * Provides a method for updating the page title after the component has been mounted.
   * @param title The page title.
   */
  setPageTitle(title) {
    this.pageTitle = title;
    this.updatePageTitle();
    this.updateBreadCrumb();
    this.updateSroPageTitle();
  }

  /**
   * Updates the SR only page title.
   */
  updateSroPageTitle() {
    // Removing the previous link.
    this.removeEle('#sr_only_page_title');
    // let cSroTemplate = template(sroTemplate);
    // noinspection JSValidateTypes
    this.appendEle(
      '#sr_only_page_title_parent',
      sroTemplate({
        url: this.URL,
        pageTitle: this.pageTitle
      })
    );
  }

  /**
   * Updates the page title in the bread crumbs.
   */
  updateBreadCrumb() {
    // Removing the previous link.
    this.removeEle('#site_page_link');
    // noinspection JSValidateTypes
    this.appendEle(
      '#vt_navtrail',
      bcTemplate({
        url: this.URL,
        pageTitle: this.pageTitle
      })
    );
  }

  /**
   * Updates the page title in the browser.
   */
  updatePageTitle() {
    // noinspection JSValidateTypes
    document.title = ptTemplate({
      pageTitle: this.pageTitle,
      siteName: this.siteName
    });
  }

  /**
   * Removes the specified tag from the DOM.
   * @param tag The tag.
   */
  removeEle(tag) {
    if (document.querySelector(tag)) {
      document.querySelector(tag).remove();
    }
  }

  /**
   * Appends the specified ele to the specified parent.
   * @param parentTag The parent.
   * @param ele The element.
   */
  appendEle(parentTag, ele) {
    if(document.querySelector(parentTag)) {
      document.querySelector(parentTag).innerHTML += ele;
    }
  }
}
