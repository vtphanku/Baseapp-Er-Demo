<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Defines the er_cases table for the ER Case Tracker.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Database\Migrations
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection PhpUnused
 * @noinspection PhpIllegalPsrClassPathInspection
 * @noinspection SqlNoDataSourceInspection
 * @noinspection SqlDialectInspection
 */
class ERCases extends Migration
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
            CREATE TABLE IF NOT EXISTS `er_cases` (
              `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT COMMENT 'The ID of the ER case.',
              `case_number`    VARCHAR(50)   NOT NULL COMMENT 'A unique human-readable case number.',
              `employee_id`    INT UNSIGNED  NOT NULL COMMENT 'The ID of the employee associated with this case.',
              `case_type`      VARCHAR(100)  NOT NULL COMMENT 'The type/category of the ER case.',
              `status`         VARCHAR(50)   NOT NULL DEFAULT 'Open' COMMENT 'The current status of the case.',
              `description`    TEXT          NOT NULL COMMENT 'A description of the ER case.',
              `assigned_to`    VARCHAR(30)   NOT NULL COMMENT 'The VT PID of the HR staff member assigned to the case.',
              `opened_date`    DATE          NOT NULL COMMENT 'The date the case was opened.',
              `closed_date`    DATE          NULL DEFAULT NULL COMMENT 'The date the case was closed.',
              `created_at`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the record was created.',
              `created_by`     VARCHAR(30)   NOT NULL COMMENT 'The VT PID of the user who created the record.',
              `updated_at`     DATETIME      NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'When the record was last updated.',
              `updated_by`     VARCHAR(30)   NULL COMMENT 'The VT PID of the user who last updated the record.',
              `deleted_at`     DATETIME      NULL COMMENT 'When the record was soft-deleted.',
              `deleted_by`     VARCHAR(30)   NULL COMMENT 'The VT PID of the user who deleted the record.',
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_er_cases_case_number` (`case_number`),
              CONSTRAINT `fk_er_cases_employee_id`
                FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`)
                ON DELETE RESTRICT ON UPDATE CASCADE
            ) ENGINE = InnoDB COMMENT = 'Contains ER case records.'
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
        $this->forge->dropTable('er_cases');
        $this->db->enableForeignKeyChecks();
    } // End down
} // End ERCases

