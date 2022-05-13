/**
 * Provides the services needed for communicating with the calendar events API endpoint.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 */

// Imports
import AjaxService from "@/services/AjaxService";

// The API end point for this service.
// Note: The URLs on linux servers are case-sensitive.
const uri = 'Api/Restricted/CalendarEvents/index/';

/**
 * Current user service
 */
export default class CalendarEventsService extends AjaxService {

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
        return this.send(this.calculatedURL + id, AjaxService.GET, null);
    }

    // noinspection JSValidateJSDoc
    /**
     * Executes an AJAX call to fetch a user.
     * @returns {Promise<AxiosResponse<any>>}
     */
    async readByDateRange(start, end) {
        let customURL = 'Api/Restricted/CalendarEvents/readByDateRange/';
        return this.send(this.prependAppBaseUrl(customURL + start + '/' + end), AjaxService.GET, null);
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
}