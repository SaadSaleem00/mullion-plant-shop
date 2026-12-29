<?php
/** Hard to kill: a chart. The longer the bar, the longer you can stay away. */
defined( 'ABSPATH' ) || exit;
get_header();
$term   = get_queried_object();
$plants = mullion_loop();
usort( $plants, function ( $a, $b ) { return $b['weeks'] <=> $a['weeks']; } );
$most = max( array_merge( array( 1 ), array_column( $plants, 'weeks' ) ) );
?>
<div class="tough">
	<header><h1><?php echo esc_html( $term->name ); ?></h1><p><?php echo esc_html( $term->description ); ?></p></header>
	<ol><?php foreach ( $plants as $plant ) : ?>
		<li style="--long:<?php echo esc_attr( round( $plant['weeks'] / $most, 3 ) ); ?>"><a href="<?php echo esc_url( $plant['url'] ); ?>"><?php echo wp_get_attachment_image( $plant['images'][0], 'woocommerce_thumbnail', false, array( 'alt' => '' ) ); ?><span class="tough-name"><strong><?php echo esc_html( $plant['name'] ); ?></strong><span><?php echo esc_html( mullion_price( $plant ) ); ?></span></span><span class="tough-bar"><b><?php echo esc_html( sprintf( _n( '%d week', '%d weeks', $plant['weeks'], 'mullion' ), $plant['weeks'] ) ); ?></b></span></a></li>
	<?php endforeach; ?></ol>
	<p class="small"><?php esc_html_e( 'How long each plant can go without water in an ordinary room in spring. In winter it is longer.', 'mullion' ); ?></p>
</div>
<?php get_footer(); ?>