<?php
/**
 * Provides the migrations needed for the calendar events table.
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
class CalendarEvents extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        $this->db->query("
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
        ");

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('calendar_events');
        $this->db->enableForeignKeyChecks();
    }
}
