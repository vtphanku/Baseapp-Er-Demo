------------------------------------------------------------
Composer command line set up for SAIT dev workstations
------------------------------------------------------------

###### DV: @version 0.0.0.A_002_23c1d12_2022-05-18_10:31:06

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

Due to the way that the VT developer workstations are managed it is recommended
to install composer as described below. Using the Windows MSI installer will set up
Composer to work for some time but more than likely Composer will be broken after
the workstation reboots.

Note: This method will ensure that composer is not removed from the workstation, but it does cause the composer command
to change from `composer` to `composer.bat`.

1) Create a directory called `Composer` on the root of the drive of your choice. If you have two drives it is highly
   suggested that you place the `Composer` directory on the D drive.
2) Open a terminal in the `Composer` directory.
3) Execute, one by one, the commands located in the `Command-line installation` on the [Download Composer] page located
   in the references.
4) Create a new text file and name it `composer.bat`.
5) Edit the `composer.bat` file and enter the following text.

```batch
@php "%~dp0composer.phar" %*
```

6) Save the file.
7) Click on the URI section of file explorer where the `composer.bat` file is located. Copy the location of where
   the `composer.bat` file is located.
8) Click on the Windows start and type `edit the system environment variables`.
9) Click on the `Environment Variables` button in the `System Properties` window that appears.
10) Click on the `Path` Variable in the `Environment Variables` window and then click the `Edit` button.
11) Click on the `New` button and then paste the location of the directory in which the `composer.bat` file resides.
12) Click on `OK` on the windows that have been open.
13) The workstation will have to be restarted before the change takes effect.
14) Ensure the `composer.bat` command is working correctly by opening a terminal and typing `composer.bat`.

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>
[Download Composer]: <https://getcomposer.org/download/>