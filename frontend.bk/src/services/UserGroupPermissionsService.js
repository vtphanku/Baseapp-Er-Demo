/**
 * Provides the services needed for communicating with the user groups API endpoint.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 1.5.2_194_522564f_2024-04-24_11:58:18
 * @since
 */

// Imports
import AjaxService from "@/services/AjaxService";

// The API end point for this service.
const uri = 'Api/Restricted/UserGroupPermissions/index/';

/**
 * Provides the user group permissions service.
 */
export default class UserGroupPermissionsService extends AjaxService {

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

    // noinspection JSValidateJSDoc,JSUnusedGlobalSymbols
    /**
     * Executes the AJAX call to fetch the user group permission for the specified ID.
     * @param id The ID.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async readUserGroupPermission(id) {
        return this.send(this.calculatedURL + id, AjaxService.GET, null);
    }

    // noinspection JSValidateJSDoc
    /**
     * Executes the AJAX call to fetch all user groups permission.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async readUserGroupPermissions() {
        return await this.send(this.calculatedURL, AjaxService.GET, null);
    }

    // noinspection JSValidateJSDoc
    /**
     * Executes the AJAX call to update the specified user group with the payload.
     * @param id The ID of the user group permission.
     * @param payload The payload.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async updateUserGroupPermission(id, payload) {
        return this.send(this.calculatedURL + id, AjaxService.PUT, payload);
    }
}