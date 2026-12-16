## 1.1.1 - 16 Dec 2026 - shop version compatible OpenCart 3.0.3.9 - 3.0.5.1

- refund from the order history without core edits (event mobipaid_refund)
- read payment results sent inside a nested response object
- compare webhook amounts at the currency's decimal places
- show a clear message when the order currency is not supported
- check the access key and add missing store currencies to the POS link before saving

## 1.1.0 - 15 Dec 2026 - shop version compatible OpenCart 3.0.3.9 - 3.0.5.1

- update compatibility with opencart 3.0.5.1 and php 8.5 (minimum opencart 3.0.3.9, php 7.4)
- sign webhook tokens with HMAC-SHA256 per order and verify amount, currency and payment id
- add rate limiting and request size limit on webhook endpoint
- fix webhook accepting forged tokens because payment data was saved without the order id
- fix webhook fatal error on php 8
- fix sql injection in saved payment results
- fix status changes failing for mobipaid orders that are not refunds
- fix wrong failed order status and broken api getPayment call
- add paid, failed and refund order status settings and debug log setting
- use configured title, description and sort order at checkout
- send cart item prices in the order currency
- validate access key format on save and never show the saved key
- redact access keys, tokens and personal data from logs
- enforce TLS 1.2, certificate checks and host allowlist for API requests
- make helper methods non-routable and remove unused code
- add translations for the storefront and fix translated brand names
- add unit tests and phpcs checks

## 1.0.0 - 27 May 2020 - shop version compatible OpenCart 3.0.x

- initial plugin.
