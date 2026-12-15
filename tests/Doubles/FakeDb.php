<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Doubles;

/** In-memory database: records every query and answers SELECTs from canned rows. */
final class FakeDb
{
 public array $queries = [];

 /** @var array<int, array{0: string, 1: array|\Throwable}> Latest rule first. */
 private array $rules = [];

 /** Answer queries matching a regex with rows (or throw the given exception). */
 public function on(string $pattern, array|\Throwable $rows): void
 {
  array_unshift($this->rules, [$pattern, $rows]);
 }

 public function query(string $sql)
 {
  $this->queries[] = $sql;

  foreach ($this->rules as [$pattern, $rows]) {
   if (1 === preg_match($pattern, $sql)) {
    if ($rows instanceof \Throwable) {
     throw $rows;
    }
    return $this->result($rows);
   }
  }

  return str_starts_with(ltrim($sql), 'SELECT') ? $this->result([]) : true;
 }

 /** Same characters as mysqli::real_escape_string. */
 public function escape(string $value): string
 {
  return str_replace(
   ['\\', "\0", "\n", "\r", "'", '"', "\x1a"],
   ['\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'],
   $value
  );
 }

 public function lastQuery(): string
 {
  return (string)end($this->queries);
 }

 private function result(array $rows): object
 {
  return (object)['row' => $rows[0] ?? [], 'rows' => $rows, 'num_rows' => count($rows)];
 }
}
