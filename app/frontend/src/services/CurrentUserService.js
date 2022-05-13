/**
 * Provides the services needed for communicating with the current user API endpoint.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @since
 */

// Imports
import AjaxService from "@/services/AjaxService";

// The API end point for this service.
// Note: The URLs on linux servers are case-sensitive.
const uri = 'Api/NonRestricted/CurrentUser/index/';

/**
 * Current user service
 */
export default class CurrentUserService extends AjaxService {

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

    /**
     * Executes an AJAX call to fetch a user.
     */
    async readCurrentUser() {
        return this.send(this.calculatedURL, AjaxService.GET, null);
    }
}