<img src="docs/cover.webp" alt="The home page of Mullion: a window with four panes, one for each direction. Each pane shows plants that grow there." width="100%">

# Mullion

A house plant shop where you start with your window. [**Pick yours**](https://mullion-plants.vercel.app)

Many house plants do not die because somebody forgot to water them. They were at the wrong window. So this shop asks one question first, which way does your window face, and only then shows you plants.

A mullion is the bar between two panes of glass. The shop is not real, but the plant advice is.

<br>

## Six collections, six pages

Most shops use one page design for every collection. Here, each one looks the way that light feels.

| | |
|---|---|
| <img src="docs/north.webp" alt="North window: a dark page with large leaves"> | **North** is dark and quiet, one plant at a time, because these plants are about their leaves. |
| <img src="docs/east.webp" alt="East window: a pale page with a sun on a line of hours"> | **East** starts at six in the morning. The sun moves along the top while the page opens. |
| <img src="docs/south.webp" alt="South window: a bright yellow page with plants in a row"> | **South** is one long sunny window sill, and you walk along it. |
| <img src="docs/west.webp" alt="West window: a photo of plants in evening light"> | **West** is evening light and two or three uneven columns. |
| <img src="docs/tough.webp" alt="Hard to kill: a chart with green bars"> | **Hard to kill** is a chart. The longer the bar, the longer your holiday can be. |

The sixth, **Safe with pets**, also lists the plants we sell that are *not* safe. That seemed more useful than hiding them.

<br>

## Collections that fill themselves

WooCommerce does not have automatic collections. In this shop, every product has a "Plant" tab: which windows it likes, how often to water it, how long you can forget it, and whether the cat may chew it. When you save the plant, it moves into the right collections on its own.

<img src="docs/plant.webp" alt="A plant page with sizes, price and care facts" width="100%">

<br>

## Where things are

| | |
|---|---|
| [`theme/mullion`](theme/mullion) | How the shop looks. The six collection pages are in `woocommerce/`, one file each |
| [`plugin/mullion-shop`](plugin/mullion-shop) | What it can do: plant details, collections, care guides, the contact form, the demo bank and an Elementor widget |
| [`setup`](setup) | The settings, plants and pages, so the shop can be built again from nothing |
| [`web`](web) | A copy of every page that runs without a server |
| [`tools`](tools) | The script that makes that copy |

There is one page built with Elementor, [Plants for a bedroom](https://mullion-plants.vercel.app/bedroom/). It uses a small widget I added, so someone who never opens a code file can choose a window and drop real plants onto a page.

<br>

## About the live version

The live address shows the copy in `web`. You can filter plants, fill a basket and have your card declined, and all of it stays in your browser. Orders, stock, accounts and the admin need the WordPress version.

<br>

Photos are from Unsplash, most of them by [feey](https://unsplash.com/@feeypflanzen). The type is Familjen Grotesk, under the Open Font License. Code: GPL 2.0 or later, like WordPress.