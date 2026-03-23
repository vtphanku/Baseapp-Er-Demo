/**
 * Provides the service for interacting with the ER Cases API endpoint.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 */

import AjaxService from '@/services/AjaxService'

const uri = 'Api/Restricted/ERCases/index'

export default class ERCasesService extends AjaxService {
  calculatedURL = ''

  constructor() {
    super()
    this.calculatedURL = this.prependAppBaseUrl(uri)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to create an ER case.
   * @param payload The ER case payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async create(payload) {
    return this.send(this.calculatedURL, AjaxService.POST, payload)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to fetch all ER cases.
   * @returns {Promise<AxiosResponse<any>>}
   */
  async read() {
    return this.send(this.calculatedURL, AjaxService.GET, null)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to update an ER case.
   * @param id The ID of the ER case to update.
   * @param payload The updated ER case payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async update(id, payload) {
    return this.send(this.calculatedURL + '/' + id, AjaxService.PUT, payload)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to delete an ER case.
   * @param id The ID of the ER case to delete.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async delete(id) {
    return this.send(this.calculatedURL + '/' + id, AjaxService.DELETE, null)
  }
}

