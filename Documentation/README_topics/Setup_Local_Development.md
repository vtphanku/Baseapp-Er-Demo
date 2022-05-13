------------------------------------------------------------
Local development environment application setup
------------------------------------------------------------

###### DV: @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

1) Perform the necessary [MAMP Pro] `httpd.conf` configurations.
   See [Mamp Pro Windows configurations](./Mamp_Pro_windows_configurations.md)
   See [Mamp Pro Mac configurations](./Mamp_Pro_mac_configurations.md)
2) Create a Mysql user, password, and database using [MAMP's PhpMyAdmin]. Keep the password generated as it will be
   needed later.
   See [Create Mysql user, password, and database](./Create_mysql_user_password_database_phpmyadmin.md)
3) Open the terminal in the root of the project and run `./Setup.sh` and follow the instructions.
   Note: There is a need to `chmod 775 ./Setup.sh` on Mac operating systems before executing `./Setup.sh`.
4) Done.

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>

[MAMP Pro]: <https://www.mamp.info/en/>

[Mysql]: <https://www.mysql.com/>

[PhpMyAdmin]: <https://www.phpmyadmin.net/>

[MAMP's PhpMyAdmin]: <http://localhost/phpmyadmin/>