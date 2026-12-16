Mobipaid for OpenCart 3 - optional core edit
============================================

The extension works without this edit. Apply it to show the Mobipaid logo
at checkout. Back up the file first, and apply the edit again after an
OpenCart update.


1. Show the Mobipaid logo at checkout
-------------------------------------

File: {your shop root folder}/catalog/view/theme/{your theme}/template/checkout/payment_method.twig

Replace:

    {{ payment_method.title }}

with:

    {% if payment_method.code == 'mobipaid' %}
      {{ payment_method.logo }}
    {% else %}
      {{ payment_method.title }}
    {% endif %}


2. Refunds need no edit
-----------------------

Installing the extension, or saving its settings once, registers the
OpenCart event "mobipaid_refund". Moving a Mobipaid order to the "Refund
Order Status" then refunds the payment in full; when Mobipaid refuses, the
status is not changed and the admin sees the error.

If you applied the api/order.php refund edit from version 1.1.0, you may
undo it. Keeping it is harmless: a payment is never refunded twice.


3. Upgrading from 1.0.0
-----------------------

- Copy the new files over the old ones.
- Open the Mobipaid settings and click Save once: this checks the order
  statuses, upgrades the database table and registers the refund event.
- Payment links created before the upgrade cannot update their order;
  the customer has to pay again from a new checkout.
