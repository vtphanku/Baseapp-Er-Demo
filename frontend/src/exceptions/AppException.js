// Provides the application exception object.
// @version 1.5.2_194_522564f_2024-04-24_11:58:18

export default class AppException {
  message = ''
  code = 0
  error = null

  /**
   * Constructor for the form submission service.
   * @constructor
   */
  constructor(message, error, code) {
    this.message = message
    this.code = code
    this.error = error
  }
}
