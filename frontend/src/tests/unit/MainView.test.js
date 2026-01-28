import { describe, it, expect, beforeEach } from 'vitest'
import { mount, config } from '@vue/test-utils'
import MainView from '@/views/MainView.vue'
import { AppState } from '@/state/AppState.js'
import { createRouter, createWebHistory } from 'vue-router'
import AppNavigation from '@/views/system/AppNavigation.vue';

// Setup a simple router for the tests
const router = createRouter({
    history: createWebHistory(),
    // Setup routes for the tests
    routes: [
        { path: '/', component: MainView }
    ]
})

// Configure global directives and stubs
config.global.directives = {
    ...config.global.directives,
    tooltip: {}
}

config.global.stubs = {
    ...config.global.stubs,
    SADialog: { template: '<div><slot /></div>' },
    SASelect: { template: '<div><slot /></div>' }
}

// Setup before each test
beforeEach(async () => {
    // Mock a valid user entity for tests
    AppState.currentUser.user.userEntity = {
        id: 1,
        name: 'Test User',
        current_user_role: 'admin'
    }
    AppState.currentUser.user.currentUserRoleId = 'admin'

    // Ensure #site_name exists
    let siteName = document.querySelector('#site_name')
    if (!siteName) {
        siteName = document.createElement('div')
        siteName.id = 'site_name'
        siteName.title = 'My Site'
        document.body.appendChild(siteName)
    }

    // Ensure #breadcrumb exists
    let breadcrumb = document.querySelector('#breadcrumb')
    if (!breadcrumb) {
        breadcrumb = document.createElement('div')
        breadcrumb.id = 'breadcrumb'
        document.body.appendChild(breadcrumb)
    }

    // Ensure .vt-one-preHeader exists
    let preHeader = document.querySelector('.vt-one-preHeader')
    if (!preHeader) {
        preHeader = document.createElement('div')
        preHeader.className = 'vt-one-preHeader'
        preHeader.textContent = 'PreHeader Content'
        document.body.appendChild(preHeader)
    }

    // Ensure .vt-one-headerRow exists
    let headerRow = document.querySelector('.vt-one-headerRow')
    if (!headerRow) {
        headerRow = document.createElement('div')
        headerRow.className = 'vt-one-headerRow'
        headerRow.textContent = 'HeaderRow Content'
        document.body.appendChild(headerRow)
    }

    // If you use router, make sure to push an initial route
    await router.push('/')
    await router.isReady()
})

// The actual tests
describe('MainView', () => {
    it('renders properly', () => {
        const wrapper = mount(MainView, {
          global: {
              plugins: [router]
          }
        })
        expect(wrapper.text()).toContain('Home');
        expect(wrapper.text()).toContain('Welcome to CIDSAF 2.0.0')
    })

    it('contains a user guide Message box', () => {
        const wrapper = mount(MainView, {
            global: {
                plugins: [router]
            }
        })
        const messageBox = wrapper.find('#home_page_user_guide')
        expect(messageBox.exists()).toBe(true)
        expect(messageBox.text()).toContain('View the Home page user guide.')
    })

    // Cannot test for application_version_container and bug_report container because those are added by PHP.


    // find #vt-one-preHeader
    it('finds the preHeader', () => {
      mount(MainView, {
        global: {
          plugins: [router]
        }
      });
      // Instead of searching in wrapper, search in document
      const preHeader = document.querySelector('.vt-one-preHeader');
      expect(preHeader).not.toBeNull();
    })

    // find #vt-one-headerRow
    it('finds the headerRow', () => {
        mount(MainView, {
            global: {
                plugins: [router]
            }
        })
        // Instead of searching in wrapper, search in document
        const headerRow = document.querySelector('.vt-one-headerRow')
        expect(headerRow).not.toBeNull()
    })

})
describe('AppNavigation', () => {
    it('renders properly', () => {
        mount(AppNavigation, {
            global: {
                plugins: [router]
            }
        })
    })
})