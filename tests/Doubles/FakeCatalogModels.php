<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Doubles;

/** account/order and catalog/product models used to build cart items. */
final class FakeCatalogModels
{
 public array $orderProducts = [];
 public array $products = [];

 public function getOrderProducts($orderId): array
 {
  return $this->orderProducts;
 }

 public function getProduct($productId): array
 {
  return $this->products[(int)$productId] ?? [];
 }
}
