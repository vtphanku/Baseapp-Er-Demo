------------------------------------------------------------
MAMP Pro configuration for local development environment
------------------------------------------------------------
###### DV: @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

Perform the instructions below to configure this application to work with CI4 clean URLs and the public folder.
NOTE: These instructions assume that the `MAMP` directory, in which the htdocs reside, are located in the D drive. You
will have to adjust the pathing to match your `MAMP` installation.

1) Start [MAMP PRO].
2) Click on `File` -> `Open Template` -> `Apache` -> `httpd.conf`.
3) Click `Ok` if `WARNING` context menu appears.
4) Locate the `<Directory "MAMP_DocumentRoot_MAMP">` reference in the file.
5) Add the following configurations below the closing `</Directory>` that matches
   the `<Directory "MAMP_DocumentRoot_MAMP">`. Replace the `baseapp` reference with the name of the project.

``` http.conf 
Alias "/baseapp/fwa" "D:\MAMP\htdocs\baseapp\CIDSAF\public\fwa" 
Alias "/baseapp" "D:\MAMP\htdocs\baseapp\public"
```

-- Note: It is recommended that you use Windows File Explorer to navigate to the cidsaf directory and then copy the
-- location from the top bar of File Explorer to get the path for the alias.

5) Save and close file.
6) Click `Yes` to restart MAMP services.

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[MAMP Pro]: <https://www.mamp.info/en/>
[Joseph Pahl]: <phanku@vt.edu>