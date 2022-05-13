<?php
/**
 * Provides the migrations for establishing the file access permissions table.
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpUnused
 * @noinspection SqlNoDataSourceInspection
 * @noinspection SqlDialectInspection
 */

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Defines the file access permissions table.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Database\Migrations
 * @copyright Virginia Tech, All Rights Reserved.
 */
class FileAccessPermissions extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `file_upload_access_permissions` (
              `file_uploads_id` INT(10) UNSIGNED NOT NULL,
              `permissions_id` INT(10) UNSIGNED NOT NULL,
              `created_at` DATETIME NOT NULL COMMENT 'When the file access permission was created.',
              PRIMARY KEY (`file_uploads_id`, `permissions_id`),
              INDEX `fk_table1_file_uploads1_idx` (`file_uploads_id` ASC),
              CONSTRAINT `fk_table1_permissions1`
                FOREIGN KEY (`permissions_id`)
                REFERENCES `permissions` (`id`)
                ON DELETE NO ACTION
                ON UPDATE NO ACTION,
              CONSTRAINT `fk_table1_file_uploads1`
                FOREIGN KEY (`file_uploads_id`)
                REFERENCES `file_uploads` (`id`)
                ON DELETE NO ACTION
                ON UPDATE NO ACTION)
            ENGINE = InnoDB
        ");

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('file_upload_access_permissions');
        $this->db->enableForeignKeyChecks();
    }
}
