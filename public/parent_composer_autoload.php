<?php
/**
 * Provides the composer autoload connection for the parent application.
 * This file allows the parent application, such as baseapp, to be able to have it own composer based dependencies.
 * This application structure allows for the baseapp to be able to also use composer to install packages needed for
 * its own functionality without the need of having the packages installed in CIDSAF.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_026_60de942_2022-05-24_16:02:10
 * @package App
 * @copyright Virginia Tech, All Rights Reserved.
 */


print "<pre>";
var_dump(getcwd());
print "</pre>";
die();
