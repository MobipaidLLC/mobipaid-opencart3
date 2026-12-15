<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Doubles;

/** checkout/order model: orders by ID and a record of history entries. */
final class FakeOrderModel
{
 public array $orders = [];
 public array $history = [];
 public ?\Exception $historyError = null;

 public function getOrder($orderId)
 {
  return $this->orders[(int)$orderId] ?? false;
 }

 public function addOrderHistory($orderId, $statusId, $comment = '', $notify = false, $override = false): void
 {
  if (null !== $this->historyError) {
   throw $this->historyError;
  }
  $this->history[] = ['order_id' => $orderId, 'status_id' => $statusId, 'comment' => $comment, 'notify' => $notify];
 }
}
