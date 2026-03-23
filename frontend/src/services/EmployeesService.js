/**
 * Provides the service for interacting with the Employees API endpoint.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 */

import AjaxService from '@/services/AjaxService'

const uri = 'Api/Restricted/Employees/index'

export default class EmployeesService extends AjaxService {
  calculatedURL = ''

  constructor() {
    super()
    this.calculatedURL = this.prependAppBaseUrl(uri)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to create an employee.
   * @param payload The employee payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async create(payload) {
    return this.send(this.calculatedURL, AjaxService.POST, payload)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to fetch all employees.
   * @returns {Promise<AxiosResponse<any>>}
   */
  async read() {
    return this.send(this.calculatedURL, AjaxService.GET, null)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to update an employee.
   * @param id The ID of the employee to update.
   * @param payload The updated employee payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async update(id, payload) {
    return this.send(this.calculatedURL + '/' + id, AjaxService.PUT, payload)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to delete an employee.
   * @param id The ID of the employee to delete.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async delete(id) {
    return this.send(this.calculatedURL + '/' + id, AjaxService.DELETE, null)
  }
}

