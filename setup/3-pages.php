<?php
// Pages, policies, care guides and menus. Safe to run again.
$photo = function ( $name ) { $p = get_page_by_path( "photo-$name", OBJECT, 'attachment' ); return $p ? $p->ID : 0; };
$put   = function ( $type, $slug, $title, $excerpt, $body, $more = array() ) {
	$old = get_page_by_path( $slug, OBJECT, $type );
	return wp_insert_post( wp_slash( array( 'ID' => $old ? $old->ID : 0, 'post_type' => $type, 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_excerpt' => $excerpt, 'post_content' => $body ) + $more ) );
};
$h = function ( $blocks ) { $o = ''; foreach ( $blocks as $b ) { $o .= '#' === $b[0] ? '<!-- wp:heading --><h2 class="wp-block-heading">' . substr( $b, 2 ) . "</h2><!-- /wp:heading -->\n" : ( '<' === $b[0] ? "<!-- wp:html -->$b<!-- /wp:html -->\n" : "<!-- wp:paragraph --><p>$b</p><!-- /wp:paragraph -->\n" ); } return $o; };

foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page', 'privacy-policy' => 'page', 'refund_returns' => 'page' ) as $slug => $type ) { $x = get_page_by_path( $slug, OBJECT, $type ); if ( $x ) { wp_delete_post( $x->ID, true ); } }
$home = $put( 'page', 'home', 'Home', '', '' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
foreach ( array( 'shop' => array( 'plants', 'All plants' ), 'cart' => array( 'basket', 'Your basket' ), 'checkout' => array( 'checkout', 'Checkout' ), 'myaccount' => array( 'account', 'Your account' ) ) as $key => $x ) { wp_update_post( array( 'ID' => wc_get_page_id( $key ), 'post_name' => $x[0], 'post_title' => $x[1] ) ); }

$delivery = $put( 'page', 'delivery', 'Delivery', 'Tracked, to anywhere in the UK, in two to three days.', $h( array(
	'# What it costs', '<table><thead><tr><th>Your plants cost</th><th>Delivery</th></tr></thead><tbody><tr><td>Less than £50</td><td>£4.95</td></tr><tr><td>£50 or more</td><td>Free</td></tr></tbody></table>',
	'# When it leaves', 'We send plants on Monday, Tuesday and Wednesday. Orders paid before noon on those days go out the same day. Anything later waits until the next sending day, so no plant spends a weekend in a van.',
	'# When it is cold or very hot', 'Below 3 °C we add a heat pack and thicker paper. Above 28 °C we wait for a cooler day and email you the new date.',
	'# When nobody is home', 'The driver leaves the box in a safe place out of the sun, or with a neighbour. You can choose one in the tracking email. Open the box the same day: the plant has been in the dark long enough.',
	'# Where we do not send', 'We cannot send plants outside the United Kingdom, including the Republic of Ireland. Plants need extra papers to cross that border.' ) ) );
$returns = $put( 'page', 'returns', 'Returns and refunds', 'If a plant fails in its first 30 days, we replace it or give your money back.', $h( array(
	'# The first 30 days', 'Send us one photo of the plant and your order number through the <a href="/contact/?topic=sick">contact page</a>. You choose: a new plant, or your money back. You do not have to send the old one back.',
	'# It arrived damaged', 'Tell us within three days and add a photo of the plant and the box. One bent leaf is normal after a journey. A broken stem is not.',
	'# You changed your mind', 'You have 14 days after delivery to tell us, and 14 more days to send the plant back in its pot. We refund the plant and the standard delivery price. You pay for the return parcel.',
	'# How you get your money', 'It goes back to the card or account you paid with, within 14 days after the plant reaches us or you send proof that you posted it.',
	'Nothing on this page takes away your rights under UK consumer law.' ) ) );
$privacy = $put( 'page', 'privacy', 'Privacy', 'What we keep, why we keep it, and how to have it deleted.', $h( array(
	'# When you order', 'We keep your name, address, email, and what you bought. We need them to send your plants, answer questions and do our accounts. UK tax law makes us keep order records for six years.',
	'# When you write to us', 'We keep your name, your email and your message until the question is answered, and for up to 12 months after that.',
	'# Who else sees it', 'The delivery company gets your name, address and email. The payment company handles your card, and we never see the number. We do not sell or lend your details to anyone.',
	'# What you can ask for', 'You can ask for a copy of what we have, ask us to correct it, or ask us to delete it. Use the <a href="/contact/">contact page</a>. We answer within one month. If you are not happy with the answer, you can complain to the Information Commissioner’s Office at ico.org.uk.' ) ) );
$cookies = $put( 'page', 'cookies', 'Cookies', 'We use only the cookies the basket needs. There is no tracking, so there is no banner.', $h( array(
	'<table><thead><tr><th>Name</th><th>What it does</th><th>How long</th></tr></thead><tbody><tr><td>woocommerce_items_in_cart</td><td>Knows if your basket has something in it</td><td>Until you close the browser</td></tr><tr><td>woocommerce_cart_hash</td><td>Notices when the basket changes</td><td>Until you close the browser</td></tr><tr><td>wp_woocommerce_session_</td><td>Finds your basket when you open another page</td><td>2 days</td></tr><tr><td>wordpress_logged_in_</td><td>Keeps you signed in to your account</td><td>Until you sign out, or 14 days</td></tr></tbody></table>',
	'If you only look around, none of these are set. If you block them, the site still opens, but the basket stays empty.' ) ) );
$terms = $put( 'page', 'terms', 'Terms', 'The rules for buying from us, as short as we could make them.', $h( array(
	'# Your order', 'The contract starts when we email you that your plants are on their way. If we cannot send something, we tell you and give your money back.',
	'# Plants are not all the same', 'Photos show a typical plant. Yours will have its own shape. Pot size and height are correct to within about 10%.',
	'# Paying', 'After you order, we check your plants and email you a secure payment link. Your plants leave when it is paid. If you do not pay within three days, we cancel the order and it costs you nothing.',
	'# Prices', 'Prices are in pounds and include VAT where it applies. If a price is clearly a mistake, we ask you before we do anything.',
	'# Safety', 'Some of our plants are harmful if a person or animal eats them. Every plant page says so. Keep those out of reach of children and pets.',
	'# If something goes wrong', 'Tell us first, and we will try to fix it. The law of England and Wales applies. If you live in Scotland or Northern Ireland, you can also use the courts there.' ) ) );
$about = $put( 'page', 'about', 'About Mullion', 'A mullion is the bar between two panes of a window. We thought that was a good place to start a plant shop.', $h( array(
	'Most plant shops sort by size, colour or price. Then the plant goes home to a window it hates. So we turned the shop around: you start with your window, and we show you what lives there.',
	'# How we choose', 'A plant gets in if it does well in a normal home, with normal heating and a normal amount of forgetting. We keep the list short, at about twenty plants.',
	'# What we promise', 'Every plant page says what the plant needs and what it does not like, before you buy it. If a plant is wrong for your window, we would rather sell you a different one.',
	'# Photos', 'The photos come from Unsplash. Most of the plants were photographed by <a href="https://unsplash.com/@feeypflanzen">feey</a>. Thank you to them, and to everyone who shares their pictures there.' ) ) );
set_post_thumbnail( $about, $photo( 'shelf' ) );
$contact = $put( 'page', 'contact', 'Ask about a plant', 'Tell us which way your window faces and what you have now. If a plant looks unwell, say how often you water it.', '<!-- wp:shortcode -->[mullion_contact]<!-- /wp:shortcode -->' );
update_option( 'wp_page_for_privacy_policy', $privacy );
update_option( 'woocommerce_terms_page_id', $terms );

$guides = array(
	array( 'yellow-leaves', 'Why are the leaves yellow?', 'Usually too much water. Check the soil before you do anything else.', '5 minutes', 'win-spider', array( '# One old leaf at the bottom', 'That is normal. Plants drop their oldest leaves to make new ones. Pull it off and forget about it.', '# Several leaves, and the soil is wet', 'The roots are drowning. Stop watering, tip out any water in the outer pot, and wait until the top half of the soil is dry. This can take two or three weeks.', '# Several leaves, and the soil is dry', 'The plant is thirsty. Stand the whole pot in a bowl of water for 20 minutes, then let it drain. Water through the top often runs down the sides and misses the roots.', '# New leaves are pale, with green lines', 'It needs food. Use half the amount of plant food on the bottle, once a month from April to September.' ) ),
	array( 'brown-tips', 'Brown tips and crispy edges', 'Dry air, tap water or hot sun. Here is how to tell which one it is.', '5 minutes', 'rattlesnake-calathea-2', array( '# Only the very tips', 'Dry air, most often in winter when the heating is on. Move the plant away from the radiator and stand it close to other plants.', '# All along the edges', 'Often the salts in tap water. Calatheas mind this the most. Use rainwater, or water from the fridge filter, and rinse the soil well once every few months.', '# Pale brown patches in the middle', 'Sunburn. Move the plant back from the glass. The patches will not turn green again, but new leaves will be fine.', 'You can cut the brown part off with clean scissors. Leave a thin brown line, because cutting into the green makes a new brown edge.' ) ),
	array( 'when-to-water', 'When to water', 'Forget the calendar. Put a finger in the soil.', '1 minute, every week', 'carry', array( 'The number of days on our plant pages is a guide for spring. In summer it is less, and in winter it can be twice as long.', '# The finger test', 'Push a finger 3 cm into the soil. For ferns and calatheas, water when the top is just dry. For most other plants, water when your fingertip feels nothing damp. For cacti and snake plants, wait until the whole pot feels light.', '# How to do it', 'Pour slowly until water comes out at the bottom. Wait ten minutes, then empty the outer pot. One good drink is better than a little every day.' ) ),
	array( 'moving-to-a-bigger-pot', 'Moving to a bigger pot', 'In spring, one size up, and not on the first day.', '20 minutes', 'roots', array( '# Does it need it?', 'Lift the plant out. If you see mostly roots and very little soil, it is time. If you see mostly soil, put it back for another year.', '# One size only', 'Choose a pot 2 to 4 cm wider. In a pot that is too big, the soil stays wet for too long and the roots rot.', '# Steps', '<ol><li>Water the plant the day before.</li><li>Put some fresh soil in the new pot.</li><li>Loosen the outside roots with your fingers.</li><li>Set the plant at the same height as before, and fill in the sides.</li><li>Water it, and keep it out of the sun for a week.</li></ol>', 'A plant that has just arrived should stay in its pot for two weeks first. One change at a time.' ) ),
	array( 'small-black-flies', 'Small black flies around the pot', 'Fungus gnats. Annoying, harmless to you, and gone in about a month.', '4 weeks', 'desk', array( 'They lay their eggs in the top layer of wet soil. Take away the wet soil, and you take away the flies.', '# What to do', '<ol><li>Let the top 3 cm of soil dry out fully, every time.</li><li>Water from below: stand the pot in water for 20 minutes.</li><li>Put a yellow sticky card in each pot to catch the adults.</li><li>Keep going for four weeks, because the eggs hatch later.</li></ol>', 'If that is not enough, ask a garden shop for nematodes. They are tiny worms that eat the larvae. You mix them with water, and they do not hurt pets or people.' ) ),
	array( 'which-way-does-my-window-face', 'Which way does my window face?', 'Your phone knows. So does your lunch break.', '1 minute', 'win-orchid', array( '# With a phone', 'Open the compass, stand with your back to the room, and point the phone at the glass. That is the direction.', '# Without a phone', 'Look out at one o’clock on a sunny day. Sun in your eyes means south. Sun only at breakfast means east. Sun only after lunch means west. Never any sun means north.', '# Things that change it', 'A tree or a tall building opposite makes any window behave more like a north one. So does standing more than two metres back. A white wall opposite does the reverse.' ) ),
);
foreach ( $guides as $i => $g ) { $id = $put( 'care_guide', $g[0], $g[1], $g[2], $h( $g[5] ), array( 'menu_order' => $i ) ); update_post_meta( $id, 'mullion_time', $g[3] ); set_post_thumbnail( $id, $photo( $g[4] ) ); }

$menu = function ( $name, $place, $items ) {
	$old = wp_get_nav_menu_object( $name );
	if ( $old ) { wp_delete_nav_menu( $old ); }
	$id  = wp_create_nav_menu( $name );
	$add = function ( $item, $parent = 0 ) use ( $id, &$add ) {
		list( $title, $kind, $ref ) = $item;
		$data = array( 'menu-item-title' => $title, 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent );
		if ( 'page' === $kind ) { $data += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $ref ); }
		elseif ( 'cat' === $kind ) { $data += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => get_term_by( 'slug', $ref, 'product_cat' )->term_id ); }
		else { $data += array( 'menu-item-type' => 'post_type_archive', 'menu-item-object' => $ref ); }
		$mine = wp_update_nav_menu_item( $id, 0, $data );
		foreach ( $item[3] ?? array() as $child ) { $add( $child, $mine ); }
	};
	foreach ( $items as $item ) { $add( $item ); }
	return array( $place => $id );
};
set_theme_mod( 'nav_menu_locations', $menu( 'Header', 'main', array(
	array( 'All plants', 'page', wc_get_page_id( 'shop' ), array( array( 'North window', 'cat', 'north-window' ), array( 'East window', 'cat', 'east-window' ), array( 'South window', 'cat', 'south-window' ), array( 'West window', 'cat', 'west-window' ) ) ),
	array( 'Safe with pets', 'cat', 'safe-with-pets' ), array( 'Hard to kill', 'cat', 'hard-to-kill' ), array( 'Plant care', 'archive', 'care_guide' ), array( 'Contact', 'page', $contact ) ) )
	+ $menu( 'Help', 'help', array( array( 'Delivery', 'page', $delivery ), array( 'Returns', 'page', $returns ), array( 'About', 'page', $about ) ) )
	+ $menu( 'Policies', 'legal', array( array( 'Privacy', 'page', $privacy ), array( 'Cookies', 'page', $cookies ), array( 'Terms', 'page', $terms ) ) ) );
flush_rewrite_rules();
echo 'pages ', wp_count_posts( 'page' )->publish, ', guides ', wp_count_posts( 'care_guide' )->publish, "\n";