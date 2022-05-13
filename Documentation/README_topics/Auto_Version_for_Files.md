------------------------------------------------------------
Auto Version for files
------------------------------------------------------------
###### DV: @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

Note: The pre-commit in this repository will only work on CIDSAF 2 based applications.

The version and since, identifiers within the file documentation blocks as well as the version identifier for this
readme are all done automatically using a hook within the [Git] system.

The versions of files within this application was done by the `pre-commit` script that is located
in the `.githooks` folder.

Note: The GIT based auto version system only works on the following file types:

    - PHP   :   *.php
    - CSS   :   *.css
    - SCSS  :   *.scss
    - JS    :   *.js
    - MD    :   *.md
    - VUE   :   *.vue

To activate the auto version:
1) Clone this repo.
2) Type the following command in the command line while being within the local repository folder:

`git config core.hooksPath ./.githooks`

NOTE: You will have to execute the `git commit` commands via the terminal using [PhpStorm] due to an un-known bug
in the `pre-commit` file for `git`. All other version control system (VCS) options within [PhpStorm] will still work
as intended.

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[PhpStorm]: <https://www.jetbrains.com/phpstorm/>
[Git]: <https://git-scm.com/>
[Joseph Pahl]: <phanku@vt.edu>
