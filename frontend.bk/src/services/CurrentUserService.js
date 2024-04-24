/**
 * Provides the services needed for communicating with the current user API endpoint.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 1.5.2_194_522564f_2024-04-24_11:58:18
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