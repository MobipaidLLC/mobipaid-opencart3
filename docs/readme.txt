Mobipaid for OpenCart 3 - core edits
====================================

The extension works without these edits. Apply them to show the Mobipaid
logo at checkout and to refund payments from the order history.
Back up both files first, and apply the edits again after an OpenCart update.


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


2. Refund from the order history
--------------------------------

File: {your shop root folder}/catalog/controller/api/order.php

In the history() method, replace:

    if ($order_info) {
        $this->model_checkout_order->addOrderHistory($order_id, $this->request->post['order_status_id'], $this->request->post['comment'], $this->request->post['notify'], $this->request->post['override']);

        $json['success'] = $this->language->get('text_success');
    } else {
        $json['error'] = $this->language->get('error_not_found');
    }

with:

    if ($order_info) {
        if ($order_info['payment_code'] == 'mobipaid') {
            $this->load->language('extension/payment/mobipaid');
            $this->load->model('mobipaid/mobipaid');

            $result = $this->model_mobipaid_mobipaid->refundPayment($order_info, $this->request->post['order_status_id']);

            if ($result['status']) {
                $this->model_checkout_order->addOrderHistory($order_id, $result['order_status_id'], $this->request->post['comment'], $this->request->post['notify'], $this->request->post['override']);
                $json['success'] = $this->language->get($result['successMessage']);
            } else {
                $json['error'] = $this->language->get($result['errorMessage']);
            }
        } else {
            $this->model_checkout_order->addOrderHistory($order_id, $this->request->post['order_status_id'], $this->request->post['comment'], $this->request->post['notify'], $this->request->post['override']);

            $json['success'] = $this->language->get('text_success');
        }
    } else {
        $json['error'] = $this->language->get('error_not_found');
    }

Moving a Mobipaid order to the "Refund Order Status" chosen in the extension
settings refunds the payment in full. Every other status change is saved as
before, and a payment that is already refunded is never refunded twice.


3. Upgrading from 1.0.0
-----------------------

- Copy the new files over the old ones.
- Open the Mobipaid settings and click Save once: this checks the order
  statuses and upgrades the database table.
- Payment links created before the upgrade cannot update their order;
  the customer has to pay again from a new checkout.
