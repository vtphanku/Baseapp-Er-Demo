// Provides the console message.
// @version 1.7.2_229_d1df6d5_2025-03-28_09:38:44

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
