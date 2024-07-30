// Provides the services needed for communicating with the user groups API endpoint.
// @version 1.7.2_223_a7b7e4e_2024-07-30_14:22:28

// Imports
import AjaxService from '@/services/AjaxService'
import axios from 'axios'

// The API end point for this service.
const uri = 'Api/Restricted/FileUploads/index/'

/**
 * Provides the user groups service.
 */
export default class FileUploadService extends AjaxService {
  // Stores the compiled URL for the end point.
  calculatedURL = ''

  /**
   * Constructor
   */
  constructor() {
    // Calling the constructor of the parent class.
    super()

    // Calculating the full URL for the API end point.
    this.calculatedURL = this.prependAppBaseUrl(uri)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes an AJAX call to create a new resource.
   * @param payload The payload for the request.
   * @param config The configurations for the request.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async create(payload, config) {
    // Setting the required headers for transporting a file upload via AJAX.
    // Merge existing config with the new header, ensuring existing headers are not overwritten
    config = {
      ...config,
      headers: {
        ...axios.defaults.headers,  // Spread existing headers first
        'Content-Type': 'multipart/form-data'  // Then overwrite 'Content-Type'
      }
    };

    return this.send(this.calculatedURL, AjaxService.POST, payload, config)
  }

  // noinspection JSValidateJSDoc,JSUnusedGlobalSymbols
  /**
   * Executes the AJAX call to fetch the resource of the ID.
   * @param id The ID.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async read(id) {
    return this.send(this.calculatedURL + id, AjaxService.GET, null)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes the AJAX call to fetch all files.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async readFiles() {
    return await this.send(this.calculatedURL, AjaxService.GET, null)
  }

  // noinspection JSValidateJSDoc
  /**
   * Executes the AJAX call to update the resource of the ID.
   * @param id The ID.
   * @param payload The payload.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async update(id, payload) {
    return this.send(this.calculatedURL + id, AjaxService.PUT, payload)
  }

  // noinspection JSValidateJSDoc,JSUnusedGlobalSymbols
  /**
   * Executes the AJAX call to delete the resource of the ID.
   * @param id The ID of the user group.
   * @returns {Promise<AxiosResponse<*>>}
   */
  async delete(id) {
    return this.send(this.calculatedURL + id, AjaxService.DELETE, null)
  }
}
