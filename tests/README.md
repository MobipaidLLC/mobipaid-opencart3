# Tests

Unit tests for the extension in `../src`. They run without OpenCart, a database or network access: `stubs/opencart.php` holds small doubles for the OpenCart classes the extension uses, and `Doubles/` holds an in-memory database and the core models it calls.

| Folder / file                   | What it covers                                                                      |
| ------------------------------- | ----------------------------------------------------------------------------------- |
| `Unit/SecurityTest.php`         | Webhook tokens, ID and key validation, amount comparison, URL checks, log redaction |
| `Unit/ApiTest.php`              | API client: allowed hosts, sandbox keys, GET-only retries, cURL transport           |
| `Unit/Catalog/ModelTest.php`    | Payment method, order statuses, logging, escaped SQL, refunds                       |
| `Unit/Catalog/CheckoutTest.php` | Cart checks, payment link request, error redirect, confirm button                   |
| `Unit/Catalog/WebhookTest.php`  | Webhook authentication, payload parsing, idempotency, size and rate limits          |
| `Unit/Admin/SettingsTest.php`   | Settings form, validation, saved access key, install and table upgrade              |
| `Unit/TemplateTest.php`         | Twig templates rendered as OpenCart 3 does (autoescape off)                         |
| `Unit/LanguageTest.php`         | Every admin and catalog translation has the keys and placeholders of en-gb          |
| `Unit/DocblockFormatTest.php`   | One docblock format across the extension PHP source                                 |

Admin and catalog declare classes with the same names (as OpenCart does), so `Unit/Admin` tests run in separate processes.

## Run

```bash
composer install
composer test                 # PHP unit tests
composer lint                 # PSR-12 and security checks
composer lint:compat          # PHP 7.4+ compatibility of src/
```

## Coverage (target: 100%)

```bash
composer test:coverage      # fails below 100% lines/methods
```

`composer test:coverage` runs `tests/run-coverage.php`, which needs no setup when PHP already has PCOV or Xdebug, or when Laravel Herd is installed (it loads Herd's bundled Xdebug for the running PHP version). Anywhere else, point it at an Xdebug binary:

```bash
MOBIPAID_XDEBUG="/path/to/xdebug.so" composer test:coverage
```

Reports are written to `coverage/php/` (HTML and Clover).
