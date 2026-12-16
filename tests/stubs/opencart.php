<?php

/**
 * Minimal doubles of the OpenCart 3 framework classes the extension uses.
 *
 * They follow OpenCart's behaviour where it matters to the extension: controllers
 * and models read services from the registry, URLs encode & as &amp;, and the
 * loader includes the extension's real model and language files.
 */

// phpcs:ignoreFile

class Registry
{
 private array $data = [];

 public function get(string $key)
 {
  return $this->data[$key] ?? null;
 }

 public function set(string $key, $value): void
 {
  $this->data[$key] = $value;
 }

 public function has(string $key): bool
 {
  return isset($this->data[$key]);
 }
}

abstract class Controller
{
 protected $registry;

 public function __construct($registry)
 {
  $this->registry = $registry;
 }

 public function __get($key)
 {
  return $this->registry->get($key);
 }

 public function __set($key, $value)
 {
  $this->registry->set($key, $value);
 }
}

abstract class Model
{
 protected $registry;

 public function __construct($registry)
 {
  $this->registry = $registry;
 }

 public function __get($key)
 {
  return $this->registry->get($key);
 }

 public function __set($key, $value)
 {
  $this->registry->set($key, $value);
 }
}

class Loader
{
 /** @var array<int, array{route: string, data: array}> */
 public array $views = [];

 public function __construct(private Registry $registry, private string $appDir) {}

 public function model(string $route): void
 {
  $key = 'model_' . str_replace('/', '_', $route);
  if ($this->registry->has($key)) {
   return;
  }

  require_once $this->appDir . 'model/' . $route . '.php';
  $class = 'Model' . preg_replace('/[^a-zA-Z0-9]/', '', ucwords($route, '/'));
  $this->registry->set($key, new $class($this->registry));
 }

 public function language(string $route): array
 {
  return $this->registry->get('language')->load($route);
 }

 public function view(string $route, array $data = []): string
 {
  $this->views[] = ['route' => $route, 'data' => $data];

  return 'view:' . $route;
 }

 public function controller(string $route): string
 {
  return 'controller:' . $route;
 }
}

class Language
{
 public array $data = [];
 public array $loaded = [];

 public function __construct(private string $appDir) {}

 public function load(string $route): array
 {
  $this->loaded[] = $route;
  $_ = [];
  $file = $this->appDir . 'language/en-gb/' . $route . '.php';
  if (is_file($file)) {
   require $file;
  }
  $this->data = array_merge($this->data, $_);

  return $this->data;
 }

 public function get(string $key)
 {
  return $this->data[$key] ?? $key;
 }

 public function set(string $key, $value): void
 {
  $this->data[$key] = $value;
 }
}

class Config
{
 private array $data = [];

 public function get(string $key)
 {
  return $this->data[$key] ?? null;
 }

 public function set(string $key, $value): void
 {
  $this->data[$key] = $value;
 }
}

class Request
{
 public array $get = [];
 public array $post = [];
 public array $server = [];
}

class Response
{
 public array $headers = [];
 public string $output = '';
 public ?string $redirect = null;

 public function addHeader(string $header): void
 {
  $this->headers[] = $header;
 }

 public function redirect(string $url): void
 {
  $this->redirect = str_replace('&amp;', '&', $url);
 }

 public function setOutput(string $output): void
 {
  $this->output = $output;
 }
}

class Session
{
 public array $data = [];
}

class Url
{
 public function link(string $route, $args = '', bool $secure = false): string
 {
  $url = ($secure ? 'https' : 'http') . '://shop.test/index.php?route=' . $route;
  if ('' !== $args) {
   $url .= str_replace('&', '&amp;', '&' . ltrim($args, '&'));
  }

  return $url;
 }
}

class Cache
{
 public array $data = [];

 public function get(string $key)
 {
  return $this->data[$key] ?? false;
 }

 public function set(string $key, $value): void
 {
  $this->data[$key] = $value;
 }
}

class Document
{
 public string $title = '';

 public function setTitle(string $title): void
 {
  $this->title = $title;
 }
}

class Cart
{
 public array $products = [];
 public bool $stock = true;

 public function hasProducts(): bool
 {
  return [] !== $this->products;
 }

 public function hasStock(): bool
 {
  return $this->stock;
 }

 public function getProducts(): array
 {
  return $this->products;
 }
}

class Currency
{
 /** Decimal places by currency code; unlisted codes have 2. */
 public array $decimals = [];

 public function getDecimalPlace(string $currency): int
 {
  return $this->decimals[$currency] ?? 2;
 }

 public function format($number, string $currency, $value = '', bool $format = true)
 {
  $amount = round((float)$number * ((float)$value ?: 1.0), 2);

  return $format ? $currency . ' ' . number_format($amount, 2) : $amount;
 }
}

class User
{
 public bool $canModify = true;

 public function hasPermission(string $key, string $route): bool
 {
  return $this->canModify;
 }
}
