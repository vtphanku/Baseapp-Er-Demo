------------------------------------------------------------
Running database migrations
------------------------------------------------------------

###### DV: @version 0.0.0.A_005_5511304_2022-05-18_15:22:47

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

Generally database migrations are executed only when first setting up the application and or when an update for an
application has been applied. Database rollback migrations should **never** be executed on a production application
until

**NOTE:** Running database migrations is considered a dangerous procedure as there is a possibility of losing production
data. Production database **should** always be backed up before any migrations are executed. Applications should be
locked in a way that prevents user from using the application while migrations are being
executed to update a production system.

Do not attempt to use the `./Initialize.sh` script in the CIDSAF project for executing database migrations for setting
up an application the first time. The `./Initialize.sh` script in CIDSAF is only for setting up the CIDSAF project for
continued development of CIDSAF.

The `./Setup.sh` script will give the option to run database migrations and seeds but do know that you can also use
the `php spark migrate` command to execute the database migrations and `php spark db:seeder` command to execute seeds.
The application and CIDSAF have been set up to work together. The migrations within CIDSAF will be automatically
executed before the migrations in for the application when the migrate command is executed. Executing the application's
Initialize seed will also, as long as not modified, execute the seeds within CIDSAF.
@See `App\Database\Seeds\Initialize.php` for more details.

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>