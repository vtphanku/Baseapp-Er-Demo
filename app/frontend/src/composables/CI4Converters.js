// noinspection DuplicatedCode
/**
 * Provides standard converters for CI4 objects.
 * @author Joseph Pahl - phanku@vt.edu
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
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