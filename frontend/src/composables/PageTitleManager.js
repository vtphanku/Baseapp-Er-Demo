/**
 * Provides code to manage the page title via SPA methods.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 1.0.1_106_5c7b377_2022-12-07_15:05:42
 */

// Importing templating from lodash.
import {template} from 'lodash';
// Importing the on mounted callback method from Vue.
import {onMounted} from "vue";
// Defines the bread crumbs template.
const bcTemplate = `
<li class="vt-breadcrumbs-item" id="site_page_link">
    <a class="vt-breadcrumbs-link" href="<%= url %>" id="application_page_link" tabindex="-1"
       title="<%= pageTitle %>">
        <%= pageTitle %>
        <span aria-hidden="true" class="breadcrumb-slash"> / </span>
    </a>
</li>
 `
// Defines the page title template.
const ptTemplate = `<%= pageTitle %> | <%= siteName %> | Virginia Tech`
// Defines the SR only template.
const sroTemplate = '<h1 class="sr-only vt-page-title" id="sr_only_page_title"><%= pageTitle %></h1>'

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
        let cSroTemplate = template(sroTemplate);
        this.appendEle('#sr_only_page_title_parent', cSroTemplate({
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
        let cBcTemplate = template(bcTemplate);
        this.appendEle('#vt_navtrail', cBcTemplate({
            url: this.URL,
            pageTitle: this.pageTitle
        }));
    }

    /**
     * Updates the page title in the browser.
     */
    updatePageTitle() {
        let cPtTemplate = template(ptTemplate);
        document.title = cPtTemplate({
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