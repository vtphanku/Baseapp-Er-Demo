// noinspection DuplicatedCode

/**
 * Provides standard converters for CI4 objects.
 * @version 1.5.2_194_522564f_2024-04-24_11:58:18
 */

// @see https://momentjs.com/
import moment from 'moment'

/**
 * Returns a promised unique ID.
 * @returns {*}
 */
export function getUID() {
  return ([1e7] + -1e3 + -4e3 + -8e3 + -1e11).replace(/[018]/g, (c) =>
    (c ^ (crypto.getRandomValues(new Uint8Array(1))[0] & (15 >> (c / 4)))).toString(16)
  )
}

/**
 * Returns the specified CI4 timestamp object as a human-readable timestamp.
 * @param timestamp The CI4 timestamp object.
 * @returns {string} The human-readable timestamp.
 */
export function formatCI4Timestamps(timestamp) {
  if (timestamp === null) {
    return 'N/A'
  }

  if (typeof timestamp.date !== 'string') {
    throw new Error('Invalid object.')
  }

  return moment(timestamp.date).format('MM-DD-YYYY LT')
}

/**
 * Returns the specified string property if it exists, non-null and non-empty, or `N/A`.
 * @param property The property.
 * @returns {string} The human-readable user string.
 */
export function formatNA(property) {
  if (!property || typeof property !== 'string') {
    return 'N/A'
  }
  return property
}

/**
 * Returns the set country or a string of "USA" if the property is not set.
 * @param property The property.
 * @returns {string} The country string.
 */
export function defaultUSACountry(property) {
  if (!property || typeof property !== 'string') {
    return 'USA'
  }

  return property
}
