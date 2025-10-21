// Provides a converter for converting bytes to human-readable format.
// @version 2.3.1_685_26778c1_2025-10-08_12:36:17

import prettyBytes from 'pretty-bytes';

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
    throw new Error('Number expected');
  }

  return prettyBytes(parseInt(num, options));
}
