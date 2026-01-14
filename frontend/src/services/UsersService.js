// Provides the services needed for communicating with the users API endpoint.
// @version 2.4.0_830_7a600cf_2026-01-14_13:32:18

// Imports
import AjaxService from '@/services/AjaxService';

// The API end point for this service.
// Note: The URLs on linux servers are case-sensitive.
const uri = 'Api/Restricted/Users/index/';

export default class UsersService extends AjaxService {
  // Stores the compiled URL for the end point.
  calculatedURL = '';

  /**
   * Constructor
   */
  constructor() {
    super();
    // Calculating the full URL for the API end point.
    this.calculatedURL = this.prependAppBaseUrl(uri);
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to create a user.
   * @param payload The payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async create(payload) {
    return this.send(this.calculatedURL, AjaxService.POST, payload);
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to fetch a user.
   * @param id The ID of the user.
   * @returns {Promise<AxiosResponse<any>>}
   */
  async read(id) {
    if (!id) {
      return this.readUsers();
    }

    return this.send(this.calculatedURL + id, AjaxService.GET, null);
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to fetch the user with the specified PID.
   * @param pid The PID.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async readByPid(pid) {
    // Note: The URLs on linux servers are case-sensitive.
    let customURI = 'Api/Restricted/Users/ReadByPid/';
    return this.send(this.prependAppBaseUrl(customURI + pid), AjaxService.GET, null);
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to fetch the auto user management configs.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async readAutoUserManagementConfigs() {
    // Note: The URLs on linux servers are case-sensitive.
    let customURI = 'Api/Restricted/Users/ReadAutoUserManagementConfigs/';
    return this.send(this.prependAppBaseUrl(customURI), AjaxService.GET, null);
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to fetch all the users of the application.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async readUsers() {
    return this.send(this.calculatedURL, AjaxService.GET, null);
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to update the specified user with the payload.
   * @param id The ID of the user to update.
   * @param payload The payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async update(id, payload) {
    return this.send(this.calculatedURL + id, AjaxService.PUT, payload);
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to delete the specified user.
   * @param id The ID of the user.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async delete(id) {
    return this.send(this.calculatedURL + id, AjaxService.DELETE, null);
  }

  /**
   * Executes an AJAX call to fetch the user with the specified PID.
   * @param pid The PID.
   */
  async isValidPid(pid) {
    // Note: The URLs on linux servers are case-sensitive.
    let customURI = 'Api/Restricted/Users/isValidPid/';
    return this.send(this.prependAppBaseUrl(customURI + pid), AjaxService.GET, null);
  }
}
