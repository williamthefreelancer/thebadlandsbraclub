<?php
/**
 * Multi-step checkout form — Contact → Review → Payment.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package BadlandsBra
 * @version 9.4.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_checkout_form', $checkout);

if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
	echo esc_html(
		apply_filters(
			'woocommerce_checkout_must_be_logged_in_message',
			__('You must be logged in to checkout.', 'woocommerce')
		)
	);
	return;
}

?>
<div class="bb-checkout">
	<header class="bb-checkout__intro">
		<p class="bb-checkout__brand"><?php echo esc_html(get_bloginfo('name')); ?></p>
		<h1 class="bb-checkout__title"><?php esc_html_e('Checkout', 'badlands-bra'); ?></h1>
		<p class="bb-checkout__lede"><?php esc_html_e('Three short steps — your details, a quick review, then payment. Exact venue details are sent after purchase.', 'badlands-bra'); ?></p>
	</header>

	<ol class="bb-steps bb-steps--checkout" aria-label="<?php esc_attr_e('Checkout steps', 'badlands-bra'); ?>">
		<li class="bb-steps__item is-active" data-step-indicator="1">
			<span class="bb-steps__num">1</span>
			<span class="bb-steps__label"><?php esc_html_e('Contact', 'badlands-bra'); ?></span>
		</li>
		<li class="bb-steps__item" data-step-indicator="2">
			<span class="bb-steps__num">2</span>
			<span class="bb-steps__label"><?php esc_html_e('Review', 'badlands-bra'); ?></span>
		</li>
		<li class="bb-steps__item" data-step-indicator="3">
			<span class="bb-steps__num">3</span>
			<span class="bb-steps__label"><?php esc_html_e('Payment', 'badlands-bra'); ?></span>
		</li>
	</ol>

	<form
		name="checkout"
		method="post"
		class="checkout woocommerce-checkout bb-checkout-form"
		action="<?php echo esc_url(wc_get_checkout_url()); ?>"
		enctype="multipart/form-data"
		aria-label="<?php echo esc_attr__('Checkout', 'woocommerce'); ?>"
		novalidate
		data-current-step="1"
	>
		<?php if ($checkout->get_checkout_fields()) : ?>
			<?php do_action('woocommerce_checkout_before_customer_details'); ?>

			<section class="bb-step is-active" data-step="1" aria-labelledby="bb-checkout-contact-title">
				<div class="bb-step__head">
					<p class="bb-step__eyebrow"><?php esc_html_e('Step 1 of 3 · Order form', 'badlands-bra'); ?></p>
					<h2 id="bb-checkout-contact-title"><?php esc_html_e('Contact', 'badlands-bra'); ?></h2>
					<p class="bb-step__lede"><?php esc_html_e('Who this order is for — we use this for receipts and gathering logistics.', 'badlands-bra'); ?></p>
				</div>

				<div class="col2-set" id="customer_details">
					<div class="col-1">
						<?php do_action('woocommerce_checkout_billing'); ?>
					</div>
					<div class="col-2">
						<?php do_action('woocommerce_checkout_shipping'); ?>
					</div>
				</div>

				<?php do_action('woocommerce_checkout_after_customer_details'); ?>

				<div class="bb-actions bb-actions--step">
					<button class="home-btn home-btn--primary" type="button" data-next-step>
						<?php esc_html_e('Continue to Review', 'badlands-bra'); ?>
					</button>
				</div>
			</section>
		<?php endif; ?>

		<?php do_action('woocommerce_checkout_before_order_review_heading'); ?>
		<?php do_action('woocommerce_checkout_before_order_review'); ?>

		<div id="order_review" class="woocommerce-checkout-review-order">
			<section class="bb-step<?php echo $checkout->get_checkout_fields() ? '' : ' is-active'; ?>" data-step="2"<?php echo $checkout->get_checkout_fields() ? ' hidden' : ''; ?> aria-labelledby="bb-checkout-review-title">
				<div class="bb-step__head">
					<p class="bb-step__eyebrow"><?php esc_html_e('Step 2 of 3 · Order form', 'badlands-bra'); ?></p>
					<h2 id="bb-checkout-review-title"><?php esc_html_e('Review', 'badlands-bra'); ?></h2>
					<p class="bb-step__lede"><?php esc_html_e('Confirm what you are buying before payment.', 'badlands-bra'); ?></p>
				</div>

				<?php woocommerce_order_review(); ?>

				<div class="bb-actions bb-actions--step">
					<?php if ($checkout->get_checkout_fields()) : ?>
						<button class="home-btn home-btn--ghost" type="button" data-prev-step>
							<?php esc_html_e('Back', 'badlands-bra'); ?>
						</button>
					<?php endif; ?>
					<button class="home-btn home-btn--primary" type="button" data-next-step>
						<?php esc_html_e('Continue to Payment', 'badlands-bra'); ?>
					</button>
				</div>
			</section>

			<section class="bb-step" data-step="3" hidden aria-labelledby="bb-checkout-payment-title">
				<div class="bb-step__head">
					<p class="bb-step__eyebrow"><?php esc_html_e('Step 3 of 3 · Order form', 'badlands-bra'); ?></p>
					<h2 id="bb-checkout-payment-title"><?php esc_html_e('Payment', 'badlands-bra'); ?></h2>
					<p class="bb-step__lede"><?php esc_html_e('Choose how you pay. You will not be charged until you place the order.', 'badlands-bra'); ?></p>
				</div>

				<div class="bb-actions bb-actions--step bb-actions--payment-nav">
					<button class="home-btn home-btn--ghost" type="button" data-prev-step>
						<?php esc_html_e('Back', 'badlands-bra'); ?>
					</button>
				</div>

				<?php woocommerce_checkout_payment(); ?>
			</section>
		</div>

		<?php do_action('woocommerce_checkout_after_order_review'); ?>
	</form>
</div>
<?php
do_action('woocommerce_after_checkout_form', $checkout);
