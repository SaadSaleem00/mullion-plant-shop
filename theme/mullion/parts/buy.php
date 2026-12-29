<?php
/** Size buttons and Add to basket. It works without JavaScript too. */
$plant = $args['plant'] ?? mullion_plant( get_the_ID() );
if ( ! $plant ) { return; }
$money = function ( $n ) { return html_entity_decode( wp_strip_all_tags( wc_price( $n ) ) ); };
$first = current( array_filter( $plant['sizes'], function ( $s ) { return $s['stock']; } ) );
$can   = $first || ( ! $plant['sizes'] && $plant['product']->is_in_stock() );
?>
<form class="buy" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
	<?php if ( $plant['sizes'] ) : ?>
	<fieldset class="sizes"><legend><?php esc_html_e( 'Size', 'mullion' ); ?></legend>
		<?php foreach ( $plant['sizes'] as $size ) : ?>
		<label class="size"><input type="radio" name="add-to-cart" value="<?php echo esc_attr( $size['id'] ); ?>" data-max="<?php echo esc_attr( $size['max'] ); ?>" data-price="<?php echo esc_attr( $money( $size['price'] ) ); ?>" <?php checked( $first && $first['id'] === $size['id'] ); disabled( ! $size['stock'] ); ?>><span><strong><?php echo esc_html( $size['name'] ); ?></strong><span><?php echo esc_html( $size['pot'] ); ?></span><b><?php echo esc_html( $size['stock'] ? $money( $size['price'] ) : __( 'Sold out', 'mullion' ) ); ?></b></span></label>
		<?php endforeach; ?>
	</fieldset>
	<?php else : ?><input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $plant['id'] ); ?>"><?php endif; ?>
	<?php if ( $can ) : ?>
	<div class="buy-row"><label class="hide" for="qty-<?php echo esc_attr( $plant['id'] ); ?>"><?php esc_html_e( 'How many', 'mullion' ); ?></label><span class="qty"><button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'One less', 'mullion' ); ?>">−</button><input id="qty-<?php echo esc_attr( $plant['id'] ); ?>" name="quantity" type="number" value="1" min="1" max="<?php echo esc_attr( $first ? $first['max'] : $plant['max'] ); ?>" inputmode="numeric"><button type="button" data-step="1" aria-label="<?php esc_attr_e( 'One more', 'mullion' ); ?>">+</button></span><button class="button" type="submit"><?php esc_html_e( 'Add to basket', 'mullion' ); ?> <span class="buy-price"><?php echo esc_html( $money( $first ? $first['price'] : $plant['price'] ) ); ?></span></button></div>
	<?php else : ?><p class="sold-out"><?php esc_html_e( 'Sold out at the moment. New plants arrive every other week.', 'mullion' ); ?></p><?php endif; ?>
</form>