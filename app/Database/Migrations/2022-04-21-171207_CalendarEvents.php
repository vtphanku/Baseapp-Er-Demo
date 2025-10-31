<?php
/**
 * Provides the migrations needed for the calendar events table.
 * @noinspection PhpUnused
 * @noinspection PhpIllegalPsrClassPathInspection
 * @noinspection SqlNoDataSourceInspection
 * @noinspection SqlDialectInspection
 */

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Defines the calendar events table.
 * @version 2.3.1_779_025df3b_2025-10-31_16:36:20
 * @package App\Database\Migrations
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CalendarEvents extends Migration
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
            CREATE TABLE IF NOT EXISTS `calendar_events` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'The ID of the calendar event.',
              `title` VARCHAR(255) NOT NULL COMMENT 'The title of the event.',
              `start` DATE NOT NULL COMMENT 'The datetime of the start of the event.',
              `end` DATE NOT NULL COMMENT 'The datetime of the end of the event. This date is exclusive.',
              `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the calendar event was created.',
              `created_by` VARCHAR(30) NOT NULL COMMENT 'The VT PID of the user who created the calendar event.',
              `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'When the event was last updated.',
              `updated_by` VARCHAR(30) NULL COMMENT 'The VT PID of the user who last updated the event.',
              `deleted_at` DATETIME NULL COMMENT 'When the event was deleted.',
              `deleted_by` VARCHAR(30) NULL COMMENT 'The VT PID of the user who deleted the event.',
              PRIMARY KEY (`id`))
            ENGINE = InnoDB
            COMMENT = 'Contains the events to be displayed on a calendar.'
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
        $this->forge->dropTable('calendar_events');
        $this->db->enableForeignKeyChecks();
    }
}
