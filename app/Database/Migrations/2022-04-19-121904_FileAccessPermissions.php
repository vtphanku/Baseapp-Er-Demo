<?php
/**
 * Provides the migrations for establishing the file access permissions table.
 * @noinspection PhpMultipleClassDeclarationsInspection
 * @noinspection PhpIllegalPsrClassPathInspection
 * @noinspection PhpUnused
 * @noinspection SqlNoDataSourceInspection
 * @noinspection SqlDialectInspection
 */

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Defines the file access permissions table.
 * @version 2.3.1_779_025df3b_2025-10-31_16:36:20
 * @package App\Database\Migrations
 * @copyright Virginia Tech, All Rights Reserved.
 */
class FileAccessPermissions extends Migration
{
    /**
     * Performs the database actions needed to establish the table.
     * @return void
     */
    public function up(): void
    {
        $this->db->disableForeignKeyChecks();

        $this->db->query(
            "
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
        "
        );

        $this->db->enableForeignKeyChecks();
    }

    /**
     * Performs the database actions needed to destruct the table.
     * @return void
     */
    public function down(): void
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('file_upload_access_permissions');
        $this->db->enableForeignKeyChecks();
    }
}
