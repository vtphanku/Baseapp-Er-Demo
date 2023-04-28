/**
 * Provides code to manage the page title via SPA methods.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 1.3.0_155_b4565f1_2023-04-28_15:40:20
 */

// Importing the on mounted callback method from Vue.
import {onMounted} from "vue";
const sroTemplate = require('@/composables/pageTitleTemplates/SroTemplate.handlebars');
const bcTemplate = require('@/composables/pageTitleTemplates/BcTemplate.handlebars');
const ptTemplate = require('@/composables/pageTitleTemplates/PtTemplate.handlebars');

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
        this.siteName = document.querySelector('#site_name').title

        onMounted(() => {
            this.updatePageTitle();
            this.updateBreadCrumb();
            this.updateSroPageTitle();
        });
    }

    /**
     * Updates the SR only page title.
     */
    updateSroPageTitle() {
        // Removing the previous link.
        this.removeEle('#sr_only_page_title');
        // let cSroTemplate = template(sroTemplate);
        this.appendEle('#sr_only_page_title_parent', sroTemplate({
            url: this.URL,
            pageTitle: this.pageTitle
        }));
    }

    /**
     * Updates the page title in the bread crumbs.
     */
    updateBreadCrumb() {
        // Removing the previous link.
        this.removeEle('#site_page_link');
        this.appendEle('#vt_navtrail', bcTemplate({
            url: this.URL,
            pageTitle: this.pageTitle
        }));
    }

    /**
     * Updates the page title in the browser.
     */
    updatePageTitle() {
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
        document.querySelector(tag).remove();
    }

    /**
     * Appends the specified ele to the specified parent.
     * @param parentTag The parent.
     * @param ele The element.
     */
    appendEle(parentTag, ele) {
        document.querySelector(parentTag).innerHTML += ele;
    }
}