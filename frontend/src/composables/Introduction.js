// Provides the console message.
// @version 2.3.1_685_26778c1_2025-10-08_12:36:17

/**
 * Console introduction
 */
export default class Introduction {
  constructor() {
    let reportIssue = 'https://forms.office.com/r/m68H444aMm';
    console.info(
      `%cBaseApp\n` +
        `%cDoes this application need fixes or improvements? ${reportIssue}\n` +
        `© Virginia Tech, All Rights Reserved\n`,
      `font-size: 3em; padding-bottom: 0.5em`,
      'padding-bottom: 0.5em'
    );
  }
}
