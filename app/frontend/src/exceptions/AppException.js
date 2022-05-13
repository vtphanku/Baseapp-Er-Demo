/**
 * Provides a class for application exceptions.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 */

export default class AppException {

    message = '';
    code = 0;
    error = null;

    /**
     * Constructor for the form submission service.
     * @constructor
     */
    constructor(message, error, code) {
        this.message = message;
        this.code = code;
        this.error = error;
    }
}