<?php
/**
 * Provides the main Tengine view.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Views\system
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection PhpIncludeInspection
 * @noinspection PhpUndefinedVariableInspection
 */

// Loading Tengine into the namespace.
require_once($_SERVER['DOCUMENT_ROOT'] . '/shared/tengine/tengine_start.php');

// Loading the auto build version file.
require_once(APPPATH. 'Views/system/build_version.php');

//Indicate what template Tengine should use.
$tengine->set_template("one");

/*
 * Do not leave the function below uncommented for production.
 * The function call below will cause Tengine to recompile its templates on each call.
 * Only use the function below if Tengine is not updating/recompiling the templates on its own.
 */
 $tengine->clear_cache();

?>
    The Division of Student Affairs' mission is to promote students learning, life skills, and personal growth through a
    strong focus on holistic student development and collaborative partnerships that deliver superior service to,
    and care for, students in the spirit of Ut Prosim.
<?php
// --> Set SEO description.
// --> NOTE: This is very important for search engines.
// --> What is placed within the meta description tag is almost allways used as the description snippet that is
// --> placed under the link for the page within the major search engines. If the description is missing
// --> generally the search engines will grab the first paragraph of text on the page.
$tengine->set_content('seo_description'); ?>
    VTNotify
<?php
// --> Set page title.
$tengine->set_content("page_title");

print $head_includes;
?>
    <link type="text/css" rel="stylesheet" href="<?= site_url("assets/tengine.css")?>" />
<?php
// --> set_content - Head Includes
// --> Allows you to add any extra Javascript and or CSS files needed for the page.
// --> This section is added in the default <head> tag AT THE TOP of the page.
// --> For any content that must be loaded at the end, use the 'javascript_includes' content section below.
$tengine->set_content("head_includes"); ?>
<?php
//
// --> Used to display any user flash messages
//
if (isset($_SESSION['USER_FLASH_MESSAGE']))
{
    print $_SESSION['USER_FLASH_MESSAGE'];
    unset($_SESSION['USER_FLASH_MESSAGE']);
}

?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1>Application name</h1>
            </div>
        </div>
    </div>
    <div id="app">
        <?= $content ?>
    </div>
    <div id="application_version_container" class="container-fluid">
        <div id="application_version">
            <div class="row">
                <div class="col-12">
                    <div id="version"><strong>Version:</strong> <?php print $build_version; ?></div>
                </div>
            </div>
        </div>
        <div id="report_bug_container">
            <div class="row">
                <div class="col">
                    <a href="https://forms.office.com/r/m68H444aMm" target="_blank">Report an issue with this application</a>
                </div>
            </div>
        </div>
    </div>
<?php

// --> Appends specified content to main section.
$tengine->set_content('main_section');
?>

<?php
// Printing out the application navigation for consumption by Tengine.
print $application_navigation;

// --> Setting the main application navigation
$tengine->set_content("main_navigation"); ?>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-131016376-11"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-131016376-11');
    </script>

<?php $tengine->set_content("javascript_includes");
