<?php
// Collections and plants. Safe to run again: it updates what is already there.
$photo = function ( $name ) { $p = get_page_by_path( "photo-$name", OBJECT, 'attachment' ); return $p ? $p->ID : 0; };
$sets  = array(
	'north-window' => array( 'North window', 'No direct sun, but steady light all day. Leaves keep their patterns here, and the soil stays damp for longer.' ),
	'east-window' => array( 'East window', 'Sun until about eleven, then a calm afternoon. Most house plants would choose this one.' ),
	'south-window' => array( 'South window', 'Sun from mid-morning to teatime. For plants that store water or grow up in the open.' ),
	'west-window' => array( 'West window', 'Shade in the morning, warm sun from about two. Good for big leaves and long stems.' ),
	'safe-with-pets' => array( 'Safe with pets', 'None of these are poisonous to cats or dogs. A pet that eats a lot of any plant can still be sick.' ),
	'hard-to-kill' => array( 'Hard to kill', 'For people who travel, forget, or have done this before and it did not end well.' ),
);
$n = 0;
foreach ( $sets as $slug => $s ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	$t ? wp_update_term( $t->term_id, 'product_cat', array( 'name' => $s[0], 'description' => $s[1] ) ) : wp_insert_term( $s[0], 'product_cat', array( 'slug' => $slug, 'description' => $s[1] ) );
	update_term_meta( get_term_by( 'slug', $slug, 'product_cat' )->term_id, 'order', ++$n );
}
foreach ( array( 'Small', 'Medium', 'Large' ) as $i => $size ) {
	if ( ! term_exists( $size, 'pa_size' ) ) { wp_insert_term( $size, 'pa_size' ); }
	update_term_meta( get_term_by( 'name', $size, 'pa_size' )->term_id, 'order', $i );
}
// slug => name, latin, windows, water (days), weeks alone, grows to, safe with pets, sizes (pot cm, height cm, price, stock) or one price, short text, long text
$plants = array(
	'snake-plant' => array( 'Snake plant', 'Dracaena trifasciata', 'n,e,s,w', 21, 4, '90 cm', 0, array( array( 9, 20, 9.5, 24 ), array( 14, 45, 24, 16 ), array( 21, 80, 52, 6 ) ), 'Stands up straight, needs almost nothing, and grows at any window you have.', 'The leaves store water, so the soil can dry out completely between drinks. In winter, once a month is plenty.', 'Too much water is the one thing that kills it. If the leaves go soft at the bottom, stop watering and let the pot dry for three weeks.' ),
	'zz-plant' => array( 'ZZ plant', 'Zamioculcas zamiifolia', 'n,e,w', 28, 5, '80 cm', 0, array( array( 12, 35, 16, 20 ), array( 17, 55, 34, 12 ), array( 21, 75, 58, 4 ) ), 'Shiny leaves that look freshly polished. Lives happily in the corner you gave up on.', 'Under the soil it has thick roots like small potatoes. That is where it keeps its water, so a month without you is no problem.', 'It grows slowly, often with one burst of new stems a year. No new leaves does not mean something is wrong.' ),
	'crispy-wave-fern' => array( 'Crispy wave fern', 'Asplenium nidus', 'n,e', 7, 1, '50 cm', 1, array( array( 9, 18, 9, 18 ), array( 14, 32, 21, 9 ) ), 'Long wavy leaves, like lasagne standing on end. Easier than most ferns.', 'Water the soil around the edge, never the middle. Water that sits in the centre makes the new leaves rot.', 'It likes a bathroom with a window. Direct sun leaves pale, dry patches that do not heal.' ),
	'rattlesnake-calathea' => array( 'Rattlesnake calathea', 'Goeppertia insignis', 'n,e', 7, 1, '60 cm', 1, array( array( 12, 30, 17, 14 ), array( 17, 50, 36, 7 ) ), 'Wavy leaves with dark spots, and purple underneath. They fold up at night and open again in the morning.', 'Keep the soil a little damp. Tap water is often the reason for brown edges, so use rainwater if you can.', 'Of the three calatheas we sell, this is the one that forgives the most.' ),
	'peacock-calathea' => array( 'Peacock calathea', 'Goeppertia makoyana', 'n,e', 6, 1, '50 cm', 1, array( array( 12, 25, 18, 12 ), array( 17, 45, 38, 5 ) ), 'Each leaf looks as if someone painted a smaller plant on it.', 'Hold a leaf up to the light: the pale parts are almost see-through. Bright sun fades them, so a soft window is best.', 'It drops its leaves in a sulk after moving house. Give it two weeks in one place before you worry.' ),
	'velvet-calathea' => array( 'Velvet calathea', 'Goeppertia warszewiczii', 'n,e', 6, 1, '80 cm', 1, array( array( 14, 35, 26, 8 ), array( 19, 60, 49, 3 ) ), 'Dark green leaves that feel like a good sofa.', 'Do not wipe or spray the leaves. The velvet marks easily. Use a soft, dry brush for dust.', 'It wants the same thing every week: damp soil, a warm room and no draughts.' ),
	'chinese-money-plant' => array( 'Chinese money plant', 'Pilea peperomioides', 'n,e', 9, 1, '30 cm', 1, array( array( 7, 12, 7.5, 30 ), array( 12, 24, 16, 15 ) ), 'Round leaves on thin stems. It makes baby plants, and you will end up giving them to friends.', 'Turn the pot a little every week, because all the leaves lean toward the glass.', 'When small plants come up beside it, wait until they are 5 cm tall. Then cut them off with some root and pot them.' ),
	'satin-pothos' => array( 'Satin pothos', 'Scindapsus pictus', 'n,e,w', 12, 2, '1.5 m, trailing', 0, array( array( 12, 20, 14, 16 ), array( 15, 40, 27, 8 ) ), 'Heart-shaped leaves with silver spots. Put it on a high shelf and let it come down.', 'The leaves curl a little when it is thirsty. Water it that day, and they are flat again the next.', 'Cut long stems back by half in spring. The pieces grow roots in a glass of water.' ),
	'philodendron-brasil' => array( 'Philodendron Brasil', 'Philodendron hederaceum', 'n,e,w', 10, 2, '2 m, trailing', 0, array( array( 12, 20, 13, 20 ), array( 15, 45, 26, 10 ) ), 'Green leaves with a stripe of lime, and no two are the same. Grows fast enough to notice.', 'More light gives you more yellow in the leaves. In a dark spot, new leaves come out plain green.', 'It trails down from a shelf or climbs up a stick, whichever you give it.' ),
	'moon-valley' => array( 'Moon Valley', 'Pilea involucrata', 'n,e', 6, 1, '25 cm', 1, array( array( 9, 10, 8.5, 18 ), array( 12, 18, 15, 9 ) ), 'Crinkled leaves with deep valleys, like a map of somewhere far away.', 'A small plant for a kitchen sill. It likes damp air, so near the sink is good.', 'Pinch off the top when it gets tall, and it grows wide instead.' ),
	'swiss-cheese-plant' => array( 'Swiss cheese plant', 'Monstera deliciosa', 'e,w', 10, 2, '2.5 m', 0, array( array( 14, 40, 24, 15 ), array( 19, 65, 46, 9 ), array( 24, 100, 85, 3 ) ), 'The one everybody knows. Give it a corner now, because it will take the corner anyway.', 'Young leaves have no holes. They come with age and light, usually after the sixth or seventh leaf.', 'The brown ropes that grow from the stem are roots. Push them into the soil, or leave them alone. Do not cut them all off.' ),
	'thai-constellation' => array( 'Thai Constellation', 'Monstera deliciosa', 'e,w', 10, 1, '1.8 m', 0, array( array( 12, 25, 65, 4 ), array( 17, 45, 120, 0 ) ), 'A Swiss cheese plant that somebody splashed with cream. Slow to grow, so it is never cheap.', 'The cream parts cannot make food for the plant, so it needs more light than a green one. Keep it out of hard sun.', 'Brown spots on the cream are normal on old leaves. On new ones, it means the soil is too wet.' ),
	'rubber-plant' => array( 'Rubber plant', 'Ficus elastica', 'e,w', 12, 2, '2 m', 0, array( array( 12, 30, 15, 14 ), array( 17, 60, 38, 8 ), array( 24, 110, 79, 3 ) ), 'Thick, dark leaves on a straight stem. A small tree for people without a garden.', 'Dust shows on the big leaves. Wipe them with a damp cloth once a month, and hold your hand under each one.', 'The white sap is sticky and can irritate your skin. Wear gloves when you cut it.' ),
	'fiddle-leaf-fig' => array( 'Fiddle leaf fig', 'Ficus lyrata', 'e,w', 10, 1, '2 m', 0, array( array( 14, 40, 29, 10 ), array( 21, 90, 72, 4 ) ), 'Beautiful and a bit dramatic. Choose its place well, then never move it.', 'It drops leaves when something changes: a new room, an open door, a cold window. Pick a bright spot and leave it there.', 'Water it well, then wait until the top 5 cm of soil is dry.' ),
	'areca-palm' => array( 'Areca palm', 'Dypsis lutescens', 'e,w', 7, 1, '2 m', 1, array( array( 17, 60, 28, 12 ), array( 24, 120, 68, 5 ) ), 'A big soft palm that is safe with cats, though the cat will want to discuss it.', 'It drinks a lot in summer and very little in winter. Feel the soil before you water it.', 'Brown tips come from dry air. Cut only the brown part, and follow the shape of the leaf.' ),
	'string-of-hearts' => array( 'String of hearts', 'Ceropegia woodii', 'e,s,w', 16, 3, '1.5 m, trailing', 1, array( array( 7, 15, 11, 16 ), array( 12, 40, 24, 6 ) ), 'Tiny hearts on threads, up to a metre and a half long. Hang it where nobody walks.', 'Squeeze a leaf. If it is firm, the plant has enough water. If it folds easily, water it.', 'The small beads on the stems can grow into new plants. Lay one on damp soil and wait.' ),
	'bird-of-paradise' => array( 'Bird of paradise', 'Strelitzia nicolai', 's,w', 9, 1, '2.5 m', 0, array( array( 19, 80, 48, 7 ), array( 27, 140, 95, 3 ) ), 'Huge leaves like paddles. It needs sun, space and somebody who is ready for a big plant.', 'The leaves split along the lines. That is how it lets the wind through at home, so it is not damage.', 'Indoors it almost never flowers. Buy it for the leaves.' ),
	'jade-plant' => array( 'Jade plant', 'Crassula ovata', 'e,s,w', 21, 4, '60 cm', 0, array( array( 9, 12, 8, 22 ), array( 14, 25, 22, 11 ) ), 'A tiny tree that can live longer than its owner. Many are passed on in families.', 'Water it only when the leaves feel a little soft. In winter, that can be six weeks.', 'With good sun, the edges of the leaves turn red. That is a happy plant, not a sick one.' ),
	'lace-aloe' => array( 'Lace aloe', 'Aristaloe aristata', 's,w', 18, 3, '15 cm', 0, 7.5, 'A small green star with white dots. The right size for a desk that gets sun.', 'Water the soil and not the middle of the star. Then let it dry out fully.', 'It makes little stars around its feet. Twist one off, let it dry for two days, and plant it.', 9, 10, 26 ),
	'three-small-cacti' => array( 'Three small cacti', 'Cactaceae', 's', 30, 5, '20 cm', 0, 18, 'Three different cacti in 6 cm pots. We choose them, and no two sets are the same.', 'From April to September, water them once a month. From October to March, do nothing at all.', 'Use folded newspaper to hold them when you repot. Your fingers will thank you.', 6, 8, 14 ),
);
add_filter( 'wp_doing_cron', '__return_true' );
$order = 0;
foreach ( $plants as $slug => $p ) {
	$order++;
	$old     = get_page_by_path( $slug, OBJECT, 'product' );
	$many    = is_array( $p[7] );
	$product = $many ? new WC_Product_Variable( $old ? $old->ID : 0 ) : new WC_Product_Simple( $old ? $old->ID : 0 );
	$images  = array();
	for ( $i = 1; $i <= 3; $i++ ) { $id = $photo( "$slug-$i" ); if ( $id ) { $images[] = $id; update_post_meta( $id, '_wp_attachment_image_alt', $p[0] ); } }
	$product->set_props( array( 'name' => $p[0], 'slug' => $slug, 'status' => 'publish', 'short_description' => $p[8], 'description' => "<h2>Looking after it</h2>\n<p>{$p[9]}</p>\n<p>{$p[10]}</p>", 'menu_order' => $order, 'image_id' => $images[0] ?? 0, 'gallery_image_ids' => array_slice( $images, 1 ), 'reviews_allowed' => false ) );
	foreach ( array( 'latin' => $p[1], 'windows' => $p[2], 'water' => $p[3], 'weeks' => $p[4], 'grows' => $p[5], 'pets' => $p[6] ? 'yes' : 'no' ) as $k => $v ) { $product->update_meta_data( "mullion_$k", $v ); }
	if ( ! $many ) {
		$product->set_props( array( 'regular_price' => $p[7], 'sku' => strtoupper( $slug ), 'manage_stock' => true, 'stock_quantity' => $p[13] ) );
		$product->save();
		echo $p[0], "\n";
		continue;
	}
	$names = array_slice( array( 'Small', 'Medium', 'Large' ), 0, count( $p[7] ) );
	$attr  = new WC_Product_Attribute();
	$attr->set_id( wc_attribute_taxonomy_id_by_name( 'size' ) );
	$attr->set_name( 'pa_size' );
	$attr->set_options( array_map( function ( $x ) { return get_term_by( 'name', $x, 'pa_size' )->term_id; }, $names ) );
	$attr->set_visible( true );
	$attr->set_variation( true );
	$product->set_attributes( array( $attr ) );
	$id = $product->save();
	foreach ( $p[7] as $i => $s ) {
		$sku  = strtoupper( $slug ) . '-' . $names[ $i ][0];
		$size = new WC_Product_Variation( wc_get_product_id_by_sku( $sku ) );
		$size->set_props( array( 'parent_id' => $id, 'attributes' => array( 'pa_size' => strtolower( $names[ $i ] ) ), 'sku' => $sku, 'regular_price' => $s[2], 'manage_stock' => true, 'stock_quantity' => $s[3], 'description' => "{$s[0]} cm pot, about {$s[1]} cm tall", 'menu_order' => $i ) );
		$size->save();
	}
	WC_Product_Variable::sync( $id );
	mullion_sort_plant( $id );
	echo $p[0], "\n";
}
wp_update_term_count_now( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'fields' => 'ids' ) ), 'product_cat' );
foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $t ) { echo "$t->slug $t->count\n"; }