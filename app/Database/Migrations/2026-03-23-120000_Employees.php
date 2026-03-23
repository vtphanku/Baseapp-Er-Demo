<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Defines the employees table for the ER Case Tracker.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Database\Migrations
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection PhpUnused
 * @noinspection PhpIllegalPsrClassPathInspection
 * @noinspection SqlNoDataSourceInspection
 * @noinspection SqlDialectInspection
 */
class Employees extends Migration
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
            CREATE TABLE IF NOT EXISTS `employees` (
              `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'The ID of the employee.',
              `pid`         VARCHAR(30)  NOT NULL COMMENT 'The VT PID of the employee.',
              `first_name`  VARCHAR(100) NOT NULL COMMENT 'The first name of the employee.',
              `last_name`   VARCHAR(100) NOT NULL COMMENT 'The last name of the employee.',
              `email`       VARCHAR(255) NOT NULL COMMENT 'The email address of the employee.',
              `department`  VARCHAR(255) NOT NULL COMMENT 'The department the employee belongs to.',
              `job_title`   VARCHAR(255) NOT NULL COMMENT 'The job title of the employee.',
              `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the record was created.',
              `created_by`  VARCHAR(30)  NOT NULL COMMENT 'The VT PID of the user who created the record.',
              `updated_at`  DATETIME     NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'When the record was last updated.',
              `updated_by`  VARCHAR(30)  NULL COMMENT 'The VT PID of the user who last updated the record.',
              `deleted_at`  DATETIME     NULL COMMENT 'When the record was soft-deleted.',
              `deleted_by`  VARCHAR(30)  NULL COMMENT 'The VT PID of the user who deleted the record.',
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_employees_pid` (`pid`)
            ) ENGINE = InnoDB COMMENT = 'Contains employee records for the ER Case Tracker.'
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
        $this->forge->dropTable('employees');
        $this->db->enableForeignKeyChecks();
    } // End down
} // End Employees

