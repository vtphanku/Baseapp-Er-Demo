/**
 * Provides standard converters for CI4 objects.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 1.5.2_194_522564f_2024-04-24_11:58:18
 */

// @see https://momentjs.com/
import moment from "moment";

/**
 * Returns the specified CI4 timestamp object as a human-readable timestamp.
 * @param timestamp The CI4 timestamp object.
 * @returns {string} The human-readable timestamp.
 */
export function formatCI4Timestamps(timestamp) {
    if (timestamp === null) {return 'N/A'}

    if (typeof timestamp.date !== 'string') {
        throw new Error('Invalid object.');
    }

    return moment(timestamp.date).format('MM-DD-YYYY LT');
}

/**
 * Returns the specified string property if it exists, non-null and non-empty, or `N/A`.
 * @param property The property.
 * @returns {string} The human-readable user string.
 */
export function formatNA(property) {
    if (!property || typeof property !== 'string') {return 'N/A'}
    return property;
}