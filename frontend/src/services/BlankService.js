/**
 * Provides a blank service for creating a new service.
 * @version 1.7.1_210_6418d8e_2024-05-22_12:19:44
 */

// Imports
import AjaxService from '@/services/AjaxService'

// The API end point for this service.
// Note: The URLs on linux servers are case-sensitive.
const uri = 'Api/Restricted/SomeController/index'

export default class BlankService extends AjaxService {
  // Stores the compiled URL for the end point.
  calculatedURL = ''

  /**
   * Constructor
   */
  constructor() {
    super()
    // Calculating the full URL for the API end point.
    this.calculatedURL = this.prependAppBaseUrl(uri)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to create a resource.
   * @param payload The payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async create(payload) {
    return this.send(this.calculatedURL, AjaxService.POST, payload)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to fetch a resource.
   * @returns {Promise<AxiosResponse<any>>}
   */
  async read() {
    return this.send(this.calculatedURL, AjaxService.GET, null)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to update a resource
   * @param id The ID of the resource to update.
   * @param payload The payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async update(id, payload) {
    return this.send(this.calculatedURL + id, AjaxService.PUT, payload)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to delete a resource.
   * @param id The ID of the resource.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async delete(id) {
    return this.send(this.calculatedURL + id, AjaxService.DELETE, null)
  }
}
