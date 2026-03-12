BaseApp
===================

###### DV: @version 2.4.0_871_3a0ac84_2026-03-12_16:53:02
### Version: @tag 2.4.0

## Description

BaseApp is the starter application to be used for creating applications using CIDSAF 2.
This description should be replaced by a description

### Deployment locations

| Environment | URL                                  |
|-------------|--------------------------------------|
| Production  | TBD                                  |
| Staging     | https://oli.students.vt.edu/baseapp/ |

[Changelog](./CHANGELOG.md)

## Contacts

- [Joseph Pahl]


## [CIDSAF] Requirement

The CodeIgniter Division of Student Affairs Framework ([CIDSAF]) is required as a submodule for this application.
PHPStorm should automatically download the [CIDSAF] submodule when this repository is cloned but Git CLI will not
automatically clone down the submodule when cloning this project however a setup script has been provided to assist with
setting up the project. The setup script should not be used on a project that is already established on a server.

Use the following command to update the [CIDSAF] module in an established project or after executing a Git pull on an
established project that [CIDSAF] has been updated.

```bash
git submodule update --init --recursive --remote
```

Auto version for files.

```bash
git config core.hooksPath ./.githooks
```

Review the [CIDSAF documentation] for information and usage.

## Important Notes:

Note that the following seeds located in the app\Database\Seeds directory are provided for ease of development only.
They should NOT be run in PRODUCTION. Do NOT add them to the Initialize.php file. Instead, a helper seed called
"RunDevOnlySeeds" has been created to run these seeds. These include:

- Employees

To run all of these "development only" seeds, use the following command from the project root:

```bash
php spark db:seed App\\Database\\Seeds\\DevelopmentOnlySeeds\\RunDevOnlySeeds
```
## Topics

### Using Base app

- [How to start a new project using Baseapp](./Documentation/README_topics/Starting_new_project_using_baseapp.md)

### Updating to CI 4.4.8

- [Updating to CI 4.4.8.md](Documentation/Update_to_CI_448/Updating_to_CI_448.md)
 
### Command line tools

- [Composer command line set up for SAIT dev workstations](./Documentation/README_topics/Composer_command_set_VT_workstations.md)
- [Node/NPM command line set up for SAIT dev workstations](./Documentation/README_topics/Node_command_set_VT_workstations.md)

### Version Control

- [Git set executable bit](./Documentation/README_topics/Git_set_executable_bit.md)
- [Auto version for files](./Documentation/README_topics/Auto_Version_for_Files.md)
- [Enforce Linux based permissions on files](./Documentation/README_topics/Enforce_Linux_based_permissions_on_files.md)

### Installation/Setup

- [Setup local development](./Documentation/README_topics/Setup_Local_Development.md)
- [Setup pre-production and production](./Documentation/README_topics/Setup_Server.md)

### Application/Framework

- [Application/Framework structure](./Documentation/README_topics/Application_framework_structure.md)
- [Dot Environment files](./Documentation/README_topics/Dot_env_files.md)
- [Running database migrations](./Documentation/README_topics/Running_databse_migrations.md)
- [Creating/Running Fabrications](./Documentation/README_topics/Fabrications.md)
- [How to handle flash messages in non-SPA](./Documentation/README_topics/Handle_flash_messages_non_spa.md)
- [Quickpay usage](./Documentation/README_topics/Quickpay_useage.md)
- [How to send email](./Documentation/README_topics/Send_email_service.md)
- [How to update the CAS CA server cert file](https://code.vt.edu/VTStudentAffairs/CIDSAF/-/blob/master/Documentation/README_topics/How_to_update_the_CAS_CA_server_cert_file.md)
- [Users auto disable feature](./Documentation/README_topics/User_auto_disable.md)

### VUE JS

- [Building SPA front ends for pre-production/production](./Documentation/README_topics/Building_spa_front_ends_production.md)

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Git]: <https://git-scm.com/>
[PHP]: <http://php.net/>
[CodeIgniter]: <https://codeigniter.com/>
[CIDSAF]: <https://code.vt.edu/VTStudentAffairs/CIDSAF>
[CIDSAF documentation]: <https://code.vt.edu/VTStudentAffairs/CIDSAF/-/blob/master/README.md>
