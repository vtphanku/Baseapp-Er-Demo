// Provides the methods to handle displaying toast messages.
// @version 2.3.1_685_26778c1_2025-10-08_12:36:17

/**
 * Handles displaying messages from an error object from a failed service call.
 * @param error The error object || an error message
 * @param life Determines how long to display the message.
 * @return {void}
 */
export function toastError(error, life = 3000) {
  if (error?.error?.response?.data?.messages === undefined) {
    // Displaying toaster message.
    this.$toast.add({
      severity: 'error',
      summary: 'Error!',
      detail: error,
      life
    });
    return;
  }
  // Displaying the errors to the user via toaster.
  for (const property in error?.error?.response?.data?.messages) {
    this.$toast.add({
      severity: 'error',
      summary: 'Error!',
      detail: error.error.response.data.messages[property],
      life
    });
  }
}

/**
 * Handles displaying a successful toast message.
 * @param message The message to display.
 * @param life Determines how long to display the message.
 * @return {void}
 */
export function toastSuccess(message, life = 4000) {
  // Displaying toaster message.
  this.$toast.add({
    severity: 'success',
    summary: 'Success',
    detail: message,
    life
  });
}

/**
 * Handles displaying a successful toast message.
 * @param message The message to display.
 * @param life Determines how long to display the message.
 * @return {void}
 */
export function toastUserError(message, life = 3000) {
  // Displaying toaster message.
  this.$toast.add({
    severity: 'error',
    summary: 'Error!',
    detail: message,
    life
  });
}

/**
 * Handles displaying an info toast message.
 * @param message The message to display.
 * @param life Determines how long to display the message.
 * @return {void}
 */
export function toastInfo(message, life = 10000) {
  // Displaying toaster message.
  this.$toast.add({
    severity: 'info',
    summary: 'Note!',
    detail: message,
    life
  });
}

/**
 * Handles display any type of toast message.
 * @param severity The type of message to display.
 * @param title The title of the message.
 * @param message The message to display.
 * @param sticky Determines if the message should be sticky.
 * @param life Determines how long to display the message.
 * @return {void}
 */
export function toastMessage(severity, title, message, sticky = false, life = 3000) {
  const messageObject = {
    severity,
    summary: title,
    detail: message
  };

  if (!sticky) {
    messageObject.life = life;
  }

  // Displaying toaster message.
  this.$toast.add(messageObject);
}
