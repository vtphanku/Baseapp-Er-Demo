/**
 * Provides a converter for converting bytes to human-readable format.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 */

import prettyBytes from "pretty-bytes";

/**
 * Converts the specified filesize number into a human-readable format.
 * @param num The number.
 * @param options The options.
 * @returns {string} The converted filesize.
 * @see https://www.npmjs.com/package/pretty-bytes/v/6.0.0
 */
export function convertBytes(num, options = null) {
    // Ensuring that the options object is an object.
    options = options || {};
    if (isNaN(parseInt(num))) {
        throw new Error("Number expected");
    }

    return prettyBytes(parseInt(num, options));
}