<?php

/**
 * Copyright © Mobipaid.
 * Licensed under the GNU General Public License v3.0 or later; see LICENSE.
 */

/**
 * Admin model of the Mobipaid payment extension.
 *
 * Creates and upgrades the tables that hold payment attempts and results,
 * and names the OpenCart order statuses preselected in the settings.
 *
 * @since 1.0.0
 */
class ModelExtensionPaymentMobipaid extends Model
{
 /**
  * OpenCart "Processing" status, preselected for paid orders.
  */
 public const DEFAULT_PROCESSING_STATUS_ID = 2;

 /**
  * OpenCart "Failed" status, preselected for failed payments.
  */
 public const DEFAULT_FAILED_STATUS_ID = 10;

 /**
  * OpenCart "Refunded" status, preselected as the status that refunds a payment.
  */
 public const DEFAULT_REFUND_STATUS_ID = 11;

 /**
  * Create the Mobipaid tables.
  *
  * Uses CREATE TABLE IF NOT EXISTS, so installing again keeps
  * existing data; older tables are upgraded afterwards.
  *
  * @return void
  */
 public function install()
 {
  $this->db->query(
   "CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "payment_mobipaid_orders` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `order_id` INT(11) NOT NULL,
    `payment_id` VARCHAR(64) NOT NULL,
    `amount` DECIMAL(15,4) NOT NULL,
    `currency` VARCHAR(3) NOT NULL,
    `result` VARCHAR(8) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `order_id` (`order_id`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
  );

  $this->db->query(
   "CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "payment_mobipaid_data` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `order_id` INT(11) NOT NULL,
    `secret_key` VARCHAR(32) NOT NULL,
    `transaction_id` VARCHAR(32) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `order_id` (`order_id`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
  );

  $this->upgrade();
 }

 /**
  * Bring tables created by 1.0.0 up to date.
  *
  * Widens the payment ID column; run on install and on every
  * settings save, and safe to run any number of times.
  *
  * @return void
  */
 public function upgrade()
 {
  $this->db->query(
   "ALTER TABLE `" . DB_PREFIX . "payment_mobipaid_orders` MODIFY `payment_id` VARCHAR(64) NOT NULL"
  );
 }
}
