// Provides the console message.
// @version 1.7.1_225_9370364_2024-12-04_16:04:20

/**
 * Console introduction
 */
export default class Introduction {
  constructor() {
    let reportIssue = 'https://forms.office.com/r/m68H444aMm'
    console.info(
      `%cBaseApp\n` +
        `%cDoes this application need fixes or improvements? ${reportIssue}\n` +
        `© Virginia Tech, All Rights Reserved\n`,
      `font-size: 3em; padding-bottom: 0.5em`,
      'padding-bottom: 0.5em'
    )
  }
}
