/**
 * Provides the console message.
 * @version 1.3.0_154_2c97bbc_2023-04-28_08:30:03
 */

/**
 * Console introduction
 */
export default class Introduction {
    constructor() {
        let reportIssue = 'https://forms.office.com/r/m68H444aMm';
        console.info(`%cBaseApp\n`
            + `%cDoes this application need fixes or improvements? ${reportIssue}\n`
            + `© Virginia Tech, All Rights Reserved\n`
            , `font-size: 3em; padding-bottom: 0.5em`, 'padding-bottom: 0.5em');
    }
}