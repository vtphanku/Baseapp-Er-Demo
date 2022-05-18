/**
 * Provides the services needed for downloading a file from the server.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_002_23c1d12_2022-05-18_10:31:06
 */

// Imports
import AjaxService from "@/services/AjaxService";

// The API end point for this service.
const uri = 'Api/Restricted/FileDownload/index/';

/**
 * Provides the user groups service.
 */
export default class FileDownloadService extends AjaxService {

    // Stores the computed URL for the end point.
    calculatedURL = '';

    /**
     * Constructor
     */
    constructor() {
        // Calling the constructor of the parent class.
        super();

        // Calculating the full URL for the API end point.
        this.calculatedURL = this.prependAppBaseUrl(uri);
    } // End constructor

    // noinspection JSValidateJSDoc,JSUnusedGlobalSymbols
    /**
     * Executes the AJAX call to fetch the resource of the ID.
     * @param id The ID.
     * @returns {Promise<AxiosResponse<*>>}
     */
    async read(id) {
        // Handle setting the unique configuration for the expected response type.
        return this.send(this.calculatedURL + id, AjaxService.GET, null, {responseType: 'blob'});
    }  // End read
} // End FileDownloadService