// src/composables/ValidationHelpers.js
// noinspection JSValidateJSDoc

import {helpers} from '@vuelidate/validators';

/**
 * Custom validator to check if the required field is not empty.
 * @param {String} fieldName The name of the field to be displayed in the error message.
 */
export const requiredWithFieldName = (fieldName) => {
  return helpers.withMessage(`${fieldName} is required`, (value) => !!value);
};
