<?php
/**
 * Starter library: WooCommerce store.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

$hintwise_orders = class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled()
	? 'admin.php?page=wc-orders'
	: 'edit.php?post_type=shop_order';

$hintwise_shop_roles = array( 'administrator', 'shop_manager' );

return array(
	array(
		'id'      => 'woo/orders',
		'section' => 'shop',
		'title'   => __( 'Process a new order', 'cedar-hintwise' ),
		'screens' => array( 'list:shop_order', 'edit:shop_order' ),
		'roles'   => $hintwise_shop_roles,
		'body'    =>
			Hintwise_Blocks::p( __( 'When a customer pays, you receive an email and the order appears in the orders list with the status <strong>Processing</strong>.', 'cedar-hintwise' ) )
			. Hintwise_Blocks::steps(
				array(
					/* translators: %s: link to the orders screen */
					sprintf( __( 'Go to %s and click the order number.', 'cedar-hintwise' ), Hintwise_Blocks::admin( $hintwise_orders, __( 'WooCommerce → Orders', 'cedar-hintwise' ) ) ),
					__( 'Check the items, the shipping address and any <strong>customer note</strong>.', 'cedar-hintwise' ),
					__( 'Pack and ship the items.', 'cedar-hintwise' ),
					__( 'Change <strong>Status</strong> to <strong>Completed</strong> and click <strong>Update</strong>. The customer is emailed that the order is on its way.', 'cedar-hintwise' ),
				)
			)
			. Hintwise_Blocks::h( __( 'What the statuses mean', 'cedar-hintwise' ) )
			. Hintwise_Blocks::bullets(
				array(
					__( '<strong>Pending payment</strong>: the order was created but not paid yet. Do not ship.', 'cedar-hintwise' ),
					__( '<strong>On hold</strong>: waiting for a manual payment such as a bank transfer. Ship once the money has arrived.', 'cedar-hintwise' ),
					__( '<strong>Processing</strong>: paid and ready to ship.', 'cedar-hintwise' ),
					__( '<strong>Completed</strong>: shipped. Nothing left to do.', 'cedar-hintwise' ),
					__( '<strong>Cancelled</strong>, <strong>Refunded</strong>, <strong>Failed</strong>: no further action.', 'cedar-hintwise' ),
				)
			)
			. Hintwise_Blocks::tip( __( 'Use <strong>Add note</strong> on the right of the order to keep a record, such as a tracking number. Choose “Note to customer” to email it to them.', 'cedar-hintwise' ) ),
	),
	array(
		'id'      => 'woo/product',
		'section' => 'shop',
		'title'   => __( 'Add or edit a product', 'cedar-hintwise' ),
		'screens' => array( 'list:product', 'edit:product' ),
		'roles'   => $hintwise_shop_roles,
		'body'    =>
			Hintwise_Blocks::steps(
				array(
					/* translators: %s: link to the new product screen */
					sprintf( __( 'Go to %s, or click an existing product to edit it.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'post-new.php?post_type=product', __( 'Products → Add New', 'cedar-hintwise' ) ) ),
					__( 'Enter the product name and a description.', 'cedar-hintwise' ),
					__( 'In the <strong>Product data</strong> box, set the <strong>Regular price</strong>. To put it on sale, enter a <strong>Sale price</strong> too (click <strong>Schedule</strong> to set start and end dates).', 'cedar-hintwise' ),
					__( 'On the <strong>Inventory</strong> tab, enter the SKU and, if you track stock, tick <strong>Manage stock</strong> and enter the quantity.', 'cedar-hintwise' ),
					__( 'On the right, choose the <strong>Product categories</strong>, set the <strong>Product image</strong> and add more photos under <strong>Product gallery</strong>.', 'cedar-hintwise' ),
					__( 'Write a <strong>Product short description</strong> (below the main editor). It appears next to the price.', 'cedar-hintwise' ),
					__( 'Click <strong>Publish</strong> (or <strong>Update</strong>).', 'cedar-hintwise' ),
				)
			)
			. Hintwise_Blocks::tip( __( 'Products with sizes or colors are <strong>Variable products</strong>. Choose that type in Product data, add the attributes, then create the variations. Ask {{contact}} to set up the first one with you.', 'cedar-hintwise' ) ),
	),
	array(
		'id'      => 'woo/stock',
		'section' => 'shop',
		'title'   => __( 'Update stock levels', 'cedar-hintwise' ),
		'screens' => array( 'list:product' ),
		'roles'   => $hintwise_shop_roles,
		'body'    =>
			Hintwise_Blocks::p( __( 'When stock is managed, WooCommerce lowers it with every order and marks the product “Out of stock” at zero.', 'cedar-hintwise' ) )
			. Hintwise_Blocks::steps(
				array(
					/* translators: %s: link to the products screen */
					sprintf( __( 'Go to %s. The <strong>Stock</strong> column shows the current level.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'edit.php?post_type=product', __( 'Products', 'cedar-hintwise' ) ) ),
					__( 'Hover over a product and click <strong>Quick Edit</strong>.', 'cedar-hintwise' ),
					__( 'Change <strong>Stock qty</strong> and click <strong>Update</strong>.', 'cedar-hintwise' ),
				)
			)
			. Hintwise_Blocks::p( __( 'To change many products at once, tick them, choose <strong>Edit</strong> from <strong>Bulk actions</strong>, click <strong>Apply</strong> and set the new stock status or quantity.', 'cedar-hintwise' ) ),
	),
	array(
		'id'      => 'woo/refund',
		'section' => 'shop',
		'title'   => __( 'Refund an order', 'cedar-hintwise' ),
		'screens' => array( 'edit:shop_order' ),
		'roles'   => $hintwise_shop_roles,
		'body'    =>
			Hintwise_Blocks::steps(
				array(
					__( 'Open the order and click <strong>Refund</strong> below the order items.', 'cedar-hintwise' ),
					__( 'Enter the quantity to refund for each item (or type a <strong>Refund amount</strong> for a partial refund) and a reason.', 'cedar-hintwise' ),
					__( 'Leave <strong>Restock refunded items</strong> ticked if the items go back on the shelf.', 'cedar-hintwise' ),
					__( 'Click <strong>Refund … via</strong> followed by the payment method to send the money back automatically. If the button only says <strong>Refund manually</strong>, the payment method cannot refund automatically: send the money yourself (for example through your bank or payment provider), then click it to record the refund.', 'cedar-hintwise' ),
				)
			)
			. Hintwise_Blocks::warn( __( 'Refunds cannot be undone. Double-check the amount before you confirm.', 'cedar-hintwise' ) ),
	),
	array(
		'id'      => 'woo/coupon',
		'section' => 'shop',
		'title'   => __( 'Create a discount coupon', 'cedar-hintwise' ),
		'screens' => array( 'list:shop_coupon', 'edit:shop_coupon' ),
		'roles'   => $hintwise_shop_roles,
		'body'    =>
			Hintwise_Blocks::steps(
				array(
					/* translators: %s: link to the new coupon screen */
					sprintf( __( 'Go to %s.', 'cedar-hintwise' ), Hintwise_Blocks::admin( 'post-new.php?post_type=shop_coupon', __( 'Marketing → Coupons → Add coupon', 'cedar-hintwise' ) ) ),
					__( 'Type the code customers will enter, e.g. <code>SPRING10</code>.', 'cedar-hintwise' ),
					__( 'Under <strong>General</strong>, choose the <strong>Discount type</strong> (percentage or fixed amount) and the <strong>Coupon amount</strong>. Set an <strong>expiry date</strong> if the offer ends.', 'cedar-hintwise' ),
					__( 'Under <strong>Usage restriction</strong> you can set a minimum spend or limit the coupon to certain products. Under <strong>Usage limits</strong> you can limit how often it can be used.', 'cedar-hintwise' ),
					__( 'Click <strong>Publish</strong>. The coupon works straight away.', 'cedar-hintwise' ),
				)
			),
	),
);
