------------------------------------------------------------
Modifying the base email template
------------------------------------------------------------

###### DV: @version 1.0.0_060_ac7e0c1_2022-07-07_10:56:42

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

The base email template has been generated using the [MJML] framework to develop the `base_email` HTML view.
This readme file provides the steps needed to update the `base_email` HTML view.

The current base email view has been generated from the `Base_Email_mjml.mjml` file that is located in `Views\email`
directory. It is worth noting that there is no way to take the generated base_email HTML and reverse engineer it back to
the MJML format.  
There is currently two options for generating the HTML from the MJML file. The first is to use the [live MJML editor]
provided by the [MJML] site. The second option is to use downloaded [MJML generator library].
[MJML generator library] is a [NodeJs] application that will need to be installed via NPM. See the [MJML] documentation
for installation process.

See [MJML documentation].

##### Generating HTML from MJML 

**Method 1**
1) Open a browser and navigate to the [live MJML editor].
2) Copy the `Base_Email_mjml.mjml` file contents and pace into the left side of the [live MJML editor].
3) Make modifications as needed. 
4) Preview the completed render on the right side of the [live MJML editor].
5) Click on the `View HTML` link in top navigation of the [live MJML editor] to copy the generated HTML and save into the `base_email.php` email view.
6) Copy your modified MJML code and paste it into the `Base_Email_mjml.mjml` file for further use.

**Method 2**
1) Install the mjml generator via NPM into your local development environment. Ensure that the mjml generator library is installed as dev dependency.
```bash
cd ./frontend
npm install mjml --save-dev
```
2) Navigate to the `app\Views\email` directory. 
3) Modify the `Base_Email_mjml.mjml` file as needed.
4) Execute the mjml generator to create the `base_email.php` view. The following instructions assume the command line is in the base of the application when starting.
```bash

cd app/Views/email
../../../frontend/node_modules/.bin/mjml -r ./Base_Email_mjml.mjml -o ./base_email.php
```
 

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[MJML]: <https://mjml.io/>

[live MJML editor]: <https://mjml.io/try-it-live>

[MJML generator library]: <https://mjml.io/download>
[MJML documentation]: <https://documentation.mjml.io/>
[NodeJs]: <https://nodejs.org/en/>

[Joseph Pahl]: <phanku@vt.edu>