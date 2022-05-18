------------------------------------------------------------
Composer command line set up for SAIT dev workstations
------------------------------------------------------------

###### DV: @version 0.0.0.A_002_23c1d12_2022-05-18_10:31:06

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

Due to the way that the VT developer workstations are managed it is recommended
to install Node as described below. Using the Windows MSI installer will set up
Node/NPM to work for some time but more than likely Node/NPM will be broken after
the workstation reboots.

1) Create a directory called `Node` on the root of the drive of your choice. If you have two drives it is highly
   suggested that you place the `Node` directory on the D drive.
2) Open a browser and point it at the [Node] download page. Download the `Windows Binary (.zip)` for 64-bit file.
3) Move the downloaded file to the `Node` directory created and unzip the contents of the zip file. A `node_modules`
   directory, and `node.exe` should exist at the root of the `Node` directory if unzipped correctly.
4) Click on the URI section of file explorer where the `node.exe` file is located. Copy the location of where
   the `node.exe` file is located.
5) Click on the Windows start and type `edit the system environment variables`.
6) Click on the `Environment Variables` button in the `System Properties` window that appears.
7) Click on the `Path` Variable in the `Environment Variables` window and then click the `Edit` button.
8) Click on the `New` button and then paste the location of the directory in which the `composer.bat` file resides.
9) Click on `OK` on the windows that have been open.
10) The workstation will have to be restarted before the change takes effect.
11) Ensure the `node` and `npm` commands are working correctly in a terminal.

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>
[Node]: <https://nodejs.org/en/download/>