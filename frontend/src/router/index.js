// Provides the routing for the front end of the application.
// @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58

// noinspection DuplicatedCode
import {createRouter, createWebHashHistory} from 'vue-router'

// Setting the components, via lazy loading, for the various routes within the front end application.
const MainView = () => Promise.resolve(import('../views/MainView.vue'))
const ManageUsers = () => Promise.resolve(import('../views/ManageUsers.vue'))
const ManageUserGroups = () => Promise.resolve(import('../views/ManageUserGroups.vue'))
const NotFound = () => Promise.resolve(import('../views/system/NotFound.vue'))
const ServerError = () => Promise.resolve(import('../views/system/ServerError.vue'))
const SAFileUploadExample = () => Promise.resolve(import('../views/SAFileUploadExample.vue'))
const FullCalendarExample = () => Promise.resolve(import('../views/FullCalendarExample.vue'))
const BlankVue = () => Promise.resolve(import('../views/BlankVue.vue'));
const ERCases = () => Promise.resolve(import('../views/ERCases.vue'));
// const ApplicationConfigurations = () => Promise.resolve(import('../views/ApplicationConfigurations.vue'));

const componentRoutes = [
  {path: '/SAAccordion', name: 'SAAccordion', component: () => import('../views/SAAccordionView.vue')},
  {path: '/SAAutoComplete', name: 'SAAutoComplete', component: () => import('../views/SAAutocompleteView.vue')},
  {path: '/SACard', name: 'SACard', component: () => import('../views/SACardView.vue')},
  {path: '/SAButton', name: 'SAButton', component: () => import('../views/SAButtonView.vue')},
  {path: '/SACheckbox', name: 'SACheckbox', component: () => import('../views/SACheckboxView.vue')},
  {path: '/SAConfirmDialog', name: 'SAConfirmDialog', component: () => import('../views/SAConfirmDialogView.vue')},
  {path: '/SAConfirmPopup', name: 'SAConfirmPopup', component: () => import('../views/SAConfirmPopupView.vue')},
  {path: '/SADataTable', name: 'SADataTable', component: () => import('../views/SADataTableView.vue')},
  {path: '/SADatePicker', name: 'SADatePicker', component: () => import('../views/SADatePickerView.vue')},
  {path: '/SADialog', name: 'SADialog', component: () => import('../views/SADialogView.vue')},
  {path: '/SAEditor', name: 'SAEditor', component: () => import('../views/SAEditorView.vue')},
  {path: '/SAFileUpload', name: 'SAFileUpload', component: () => import('../views/SAFileUploadView.vue')},
  {path: '/SAForm', name: 'SAForm', component: () => import('../views/SAFormView.vue')},
  {path: '/SAHokieID', name: 'SAHokieID', component: () => import('../views/SAHokieIDView.vue')},
  {path: '/SAIconField', name: 'SAIconField', component: () => import('../views/SAIconFieldView.vue')},
  {path: '/SAInputMask', name: 'SAInputMask', component: () => import('../views/SAInputMaskView.vue')},
  {path: '/SAInputText', name: 'SAInputText', component: () => import('../views/SAInputTextView.vue')},
  {path: '/SAInputNumber', name: 'SAInputNumber', component: () => import('../views/SAInputNumberView.vue')},
  {path: '/SARouterLink', name: 'SARouterLink', component: () => import('../views/SARouterLinkView.vue')},
  {path: '/SAListbox', name: 'SAListbox', component: () => import('../views/SAListboxView.vue')},
  {path: '/SAMessage', name: 'SAMessage', component: () => import('../views/SAMessageView.vue')},
  {path: '/SAMultiSelect', name: 'SAMultiSelect', component: () => import('../views/SAMultiSelectView.vue')},
  {path: '/SAOrderList', name: 'SAOrderList', component: () => import('../views/SAOrderListView.vue')},
  {path: '/SAPanel', name: 'SAPanel', component: () => import('../views/SAPanelView.vue')},
  {path: '/SAPassword', name: 'SAPassword', component: () => import('../views/SAPasswordView.vue')},
  {path: '/SAPaginator', name: 'SAPaginator', component: () => import('../views/SAPaginatorView.vue')},
  {path: '/SAPickList', name: 'SAPickList', component: () => import('../views/SAPickListView.vue')},
  {path: '/SARadioButton', name: 'SARadioButton', component: () => import('../views/SARadioButtonView.vue')},
  {path: '/SAResponsiveTable', name: 'SAResponsiveTable', component: () => import('../views/SAResponsiveTableView.vue')},
  {path: '/SASelect', name: 'SASelect', component: () => import('../views/SASelectView.vue')},
  {path: '/SASelectButton', name: 'SASelectButton', component: () => import('../views/SASelectButtonView.vue')},
  {path: '/SAStepper', name: 'SAStepper', component: () => import('../views/SAStepperView.vue')},
  {path: '/SATabs', name: 'SATabs', component: () => import('../views/SATabsView.vue')},
  {path: '/SATextarea', name: 'SATextarea', component: () => import('../views/SATextareaView.vue')},
  {path: '/SAToast', name: 'SAToast', component: () => import('../views/SAToastView.vue')},
  {path: '/SAYesNoSelectButton', name: 'SAYesNoSelectButton', component: () => import('../views/SAYesNoSelectButtonView.vue')},
  {path: '/SAUSPhoneNumber', name: 'SAUSPhoneNumber', component: () => import('../views/SAUSPhoneNumberView.vue')},
  {path: '/SAUSStateSelect', name: 'SAUSStateSelect', component: () => import('../views/SAUSStateSelectView.vue')},
];

const router = createRouter({
    history: createWebHashHistory(import.meta.env.BASE_URL),
    routes: [
        ...componentRoutes,
        {path: '/', name: 'Home', component: MainView},
        {path: '/ManageUsers', name: 'ManageUsers', component: ManageUsers},
        {path: '/ManageUserGroups', name: 'ManageUserGroups', component: ManageUserGroups},
        {path: '/FileUpload', name: 'FileUploadExample', component: SAFileUploadExample},
        {path: '/FullCalendar', name: 'FullCalendar', component: FullCalendarExample},
        {path: "/BlankVue", name: "BlankVue", component: BlankVue},
        {path: '/ERCases', name: 'ERCases', component: ERCases},
        // {
        //     path: '/ApplicationConfigurations',
        //     name: 'ApplicationConfigurations',
        //     component: ApplicationConfigurations,
        // },
        {path: '/serverError', name: 'ServerError', component: ServerError},
        // // Catch all for displaying 404 for a route not defined.
        {path: '/:pathMatch(.*)*', name: 'NotFound', component: NotFound}
    ]
})

export default router
