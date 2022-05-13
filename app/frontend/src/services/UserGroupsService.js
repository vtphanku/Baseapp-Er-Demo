/**
 * Provides the services needed for communicating with the user groups API endpoint.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @since
 */

// Imports
import AjaxService from "@/services/AjaxService";

// The API end point for this service.
const uri = 'Api/Restricted/UserGroups/index/';

/**
 * Provides the user groups service.
 */
export default class UserGroupsService extends AjaxService {

    // Stores the compiled URL for the end point.
    calculatedURL = '';

    /**
     * Constructor
     */
    constructor() {
        // Calling the constructor of the parent class.
        super();
        // Calculating the full URL for the API end point.
        this.calculatedURL = this.prependAppBaseUrl(uri);
    }

    // noinspection JSValidateJSDoc
    /**
     * Executes an AJAX call to create a new user group.
     * @param payload The payload for the request.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async createUserGroup(payload) {
        return this.send(this.calculatedURL, AjaxService.POST, payload);
    }

    // noinspection JSValidateJSDoc,JSUnusedGlobalSymbols
    /**
     * Executes the AJAX call to fetch the user group for the specified ID.
     * @param id The ID.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async readUserGroup(id) {
        return this.send(this.calculatedURL + id, AjaxService.GET, null);
    }

    // noinspection JSValidateJSDoc
    /**
     * Executes the AJAX call to fetch all user groups.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async readUserGroups() {
        return await this.send(this.calculatedURL, AjaxService.GET, null);
    }

    // noinspection JSValidateJSDoc
    /**
     * Executes the AJAX call to update the specified user group with the payload.
     * @param id The ID of the user group.
     * @param payload The payload.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async updateUserGroup(id, payload) {
        return this.send(this.calculatedURL + id, AjaxService.PUT, payload);
    }

    // noinspection JSValidateJSDoc,JSUnusedGlobalSymbols
    /**
     * Executes the AJAX call to delete the specified user group.
     * @param id The ID of the user group.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async deleteUserGroup(id) {
        return this.send(this.calculatedURL + id, AjaxService.DELETE, null);
    }
}