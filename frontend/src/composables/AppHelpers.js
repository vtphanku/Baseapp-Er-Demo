//  Provides common methods.
// @version 1.5.2_194_522564f_2024-04-24_11:58:18

/**
 * Returns the specified phone number formatted.
 * @param phoneNumber The phone number.
 * @returns {string|null} The formatted phone number.
 */
export function formatPhoneNumber(phoneNumber = '') {
    if (!phoneNumber) return null

    if (phoneNumber.length > 10) {
        return phoneNumber
    }

    let cleaned = phoneNumber.replace(/\D/g, ''),
        match = cleaned.match(/^(\d{3})(\d{3})(\d{4})$/)
    return '(' + match[1] + ') ' + match[2] + '-' + match[3]
}
