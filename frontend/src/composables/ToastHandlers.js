// Provides the methods to handle displaying toast messages.
// @version 2.0.0_282_904280b_2025-04-11_16:30:02

/**
 * Handles displaying messages from an error object from a failed service call.
 * @param error The error.
 */
export function toastError(error) {
  if(error?.error?.response?.data?.messages === undefined) {
    // Displaying toaster message.
    this.$toast.add({
      severity: 'error',
      summary: 'Error!',
      detail: error,
      life: 3000
    })
    return
  }
  // Displaying the errors to the user via toaster.
  for (const property in error?.error?.response?.data?.messages) {
    this.$toast.add({
      severity: 'error',
      summary: 'Error!',
      detail: error.error.response.data.messages[property],
      life: 3000
    })
  }

}

/**
 * Handles displaying a successful toast message.
 * @param message The message to display.
 */
export function toastSuccess(message) {
  // Displaying toaster message.
  this.$toast.add({
    severity: 'success',
    summary: 'Success',
    detail: message,
    life: 4000
  })
}

/**
 * Handles displaying a successful toast message.
 * @param message The message to display.
 */
export function toastUserError(message) {
  // Displaying toaster message.
  this.$toast.add({
    severity: 'error',
    summary: 'Error!',
    detail: message,
    life: 3000
  })
}
