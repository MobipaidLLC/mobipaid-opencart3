<?php

// phpcs:ignoreFile

namespace Mobipaid\OpenCart\Test\Unit;

use Mobipaid\OpenCart\Test\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/** Renders the templates with Twig as OpenCart 3 does (autoescape off). */
final class TemplateTest extends TestCase
{
 private function render(string $dir, string $template, array $data): string
 {
  $twig = new Environment(new FilesystemLoader(MOBIPAID_SRC . '/' . $dir), ['autoescape' => false, 'strict_variables' => false]);

  return $twig->render($template, $data);
 }

 public function test_admin_form_never_prints_the_access_key(): void
 {
  $html = $this->render('admin/view/template', 'extension/payment/mobipaid.twig', [
   'access_key_saved' => true,
   'payment_mobipaid_access_key' => 'mp_live_mustnotshow',
   'BACKEND_CH_ACCESS_KEY_SAVED' => 'Saved. Leave blank to keep the current key.',
   'order_statuses' => [['order_status_id' => '2', 'name' => 'Processing'], ['order_status_id' => '10', 'name' => 'Failed']],
   'geo_zones' => [['geo_zone_id' => '3', 'name' => 'UK']],
   'payment_mobipaid_processing_status_id' => 2,
   'payment_mobipaid_failed_status_id' => '10',
   'payment_mobipaid_geo_zone_id' => '3',
   'payment_mobipaid_debug' => 1,
   'payment_mobipaid_status' => 0,
   'error_access_key' => 'Access Key is required.',
   'version' => '<1.1.0>',
  ]);

  $this->assertStringNotContainsString('mp_live_mustnotshow', $html);
  $this->assertStringContainsString('name="payment_mobipaid_access_key" value="" placeholder="Saved. Leave blank to keep the current key."', $html);
  $this->assertStringContainsString('autocomplete="new-password"', $html);
  $this->assertStringContainsString('<option value="2" selected="selected">Processing</option>', $html);
  $this->assertStringContainsString('<option value="10" selected="selected">Failed</option>', $html);
  $this->assertStringContainsString('<option value="3" selected="selected">UK</option>', $html);
  $this->assertMatchesRegularExpression('#id="input-debug".*?<option value="1" selected="selected">#s', $html);
  $this->assertMatchesRegularExpression('#id="input-status".*?<option value="0" selected="selected">#s', $html);
  $this->assertStringContainsString('<div class="text-danger">Access Key is required.</div>', $html);
  $this->assertStringContainsString('&lt;1.1.0&gt;', $html);
  foreach (['processing', 'failed', 'refund'] as $type) {
   $this->assertStringContainsString('name="payment_mobipaid_' . $type . '_status_id"', $html);
  }
 }

 public function test_confirm_button_and_description(): void
 {
  $html = $this->render('catalog/view/theme/default/template', 'extension/payment/mobipaid/confirm.twig', [
   'action' => 'https://shop.test/index.php?route=checkout/mobipaid',
   'button_confirm' => 'Confirm Order',
   'description' => 'Pay by card',
  ]);

  $this->assertStringContainsString('<p>Pay by card</p>', $html);
  $this->assertStringContainsString('<form action="https://shop.test/index.php?route=checkout/mobipaid" method="post">', $html);
  $this->assertStringContainsString('value="Confirm Order" id="button-confirm"', $html);
  $this->assertStringNotContainsString('<p>', $this->render('catalog/view/theme/default/template', 'extension/payment/mobipaid/confirm.twig', []));
 }
}
