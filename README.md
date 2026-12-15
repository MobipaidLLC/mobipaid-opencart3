<div align="center">

  <h1>Mobipaid for OpenCart 3</h1>
  <p>
    Official OpenCart 3 payment extension for Mobipaid!
  </p>

  <h4>
    <a href="https://github.com/MobipaidLLC/mobipaid-opencart3#readme">Documentation</a>
    <span> · </span>
    <a href="https://github.com/MobipaidLLC/mobipaid-opencart3/issues/">Report Bug</a>
    <span> · </span>
    <a href="https://github.com/MobipaidLLC/mobipaid-opencart3/issues/">Request Feature</a>
  </h4>
</div>

<br />

<!-- About the Project -->

## 📝 About the Project

The **Mobipaid for OpenCart 3** extension lets merchants accept card-not-present payments in their OpenCart store. Customers pay on Mobipaid's hosted payment page with credit/debit cards, Apple Pay, Google Pay, SEPA, Nedbank EFT and more, and the order is updated by a signed webhook.

<!-- Features -->

### 🌟 Features

- **Hosted Checkout**: Redirects customers to a Mobipaid payment link per order.
- **Order Statuses**: Pick the paid, failed and refund statuses in the settings.
- **Refunds**: Full refunds by moving an order to the chosen refund order status.
- **Signed Webhooks**: HMAC-SHA256 tokens, amount checks and idempotent updates.
- **Translations**: Ready out of the box with translations for over 18 languages.
- **Sandbox & Live**: Test and live modes driven by your Mobipaid API access key.
- **Safe Logging**: Optional debug log with keys, tokens and card data redacted.

<!-- Getting Started -->

## 🚀 Getting Started

<!-- Prerequisites -->

### 🔧 Prerequisites

- **OpenCart** (v3.0.3.9 – v3.0.5.1)
- **PHP** (v7.4+ required, as supported by your OpenCart version)
- **SSL Certificate** (HTTPS required for production mode)
- An active **Mobipaid Merchant Account** and **API Access Key** from the [Mobipaid Portal](https://merchant.mobipaid.com)

<!-- Installation -->

### 🏃 Installation

1. Copy the contents of `src/` into your OpenCart root, so `src/admin` merges into `admin` and `src/catalog` into `catalog`.
2. Go to **Extensions > Extensions > Payments**, install **Mobipaid**, then click **Edit**.
3. Enter your access key, check the order statuses and set **Status** to **Enabled**.
4. To show the logo at checkout and refund from the order history, apply the two core edits in [docs/readme.txt](docs/readme.txt).

<!-- Available Settings -->

### 📜 Available Settings

| Setting               | Description                                                           |
| --------------------- | --------------------------------------------------------------------- |
| `Title`               | Payment method title presented to customers during checkout.          |
| `Description`         | Payment method description displayed above the confirm button.        |
| `Access Key`          | API access key from the Mobipaid Merchant Portal (never shown again). |
| `Paid Order Status`   | Order status set when Mobipaid accepts the payment.                   |
| `Failed Order Status` | Order status set when the payment fails.                              |
| `Refund Order Status` | Moving an order to this status refunds its Mobipaid payment in full.  |
| `Geo Zone`            | Offer Mobipaid only to addresses in this geo zone.                    |
| `Debug Log`           | Write redacted payment details to `mobipaid.log` in the logs folder.  |
| `Status`              | Enable or disable Mobipaid on the checkout page.                      |
| `Sort Order`          | Position of Mobipaid in the list of payment methods.                  |

<!-- Development -->

### 🧪 Development

```bash
  composer install
  composer test            # PHP unit tests
  composer test:coverage   # fails below 100%
  composer lint            # PSR-12 and security checks
  composer lint:compat     # PHP 7.4+ compatibility
```

See [tests/README.md](tests/README.md) for details.

<!-- Contributing -->

## 👋 Contributing

Contributions are welcome! Please read our [Contributing Guidelines](.github/CONTRIBUTING.md) for details on our code of conduct, the Git branching and release workflow (`develop-<version>` ➔ `v<version>` ➔ `master`), and how to submit pull requests.

<!-- License -->

## ⚠️ License

This extension is licensed under the [GNU General Public License v3.0](./LICENSE).

<!-- Contact -->

## 🤝 Contact

Mobipaid Team - [info@mobipaid.com](mailto:info@mobipaid.com)

Project Link: [https://github.com/MobipaidLLC/mobipaid-opencart3](https://github.com/MobipaidLLC/mobipaid-opencart3)

<!-- Acknowledgements -->

## 🎓 Acknowledgements

We extend our gratitude to the creators and maintainers of the outstanding tools and libraries that power this project:

- [OpenCart](https://www.opencart.com/) - For the eCommerce platform and extension architecture.
- [Twig](https://twig.symfony.com/) - For the template engine behind OpenCart 3 views.
- [Mobipaid Engineering](https://mobipaid.com) - For payment infrastructure and API v2 services.
