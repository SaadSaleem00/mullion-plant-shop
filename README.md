<img src="docs/cover.webp" alt="The home page of Mullion: a window with four panes, one for each direction. Each pane shows plants that grow there." width="100%">

# Mullion

A house plant shop where you start with your window. [**Pick yours**](https://mullion-plants.vercel.app)

Many house plants do not die because somebody forgot to water them. They were at the wrong window. So this shop asks one question first, which way does your window face, and only then shows you plants.

A mullion is the bar between two panes of glass.

<br>

## Six collections, six pages

Most shops use one page design for every collection. Here, each one looks the way that light feels.

| | |
|---|---|
| <img src="docs/north.webp" alt="North window: a dark page with large leaves"> | **North** is dark and quiet, one plant at a time, because these plants are about their leaves. |
| <img src="docs/east.webp" alt="East window: a pale page with one large plant"> | **East** is pale morning light, with one large plant standing in the sun. |
| <img src="docs/south.webp" alt="South window: a bright yellow page with plants in a row"> | **South** is one long sunny window sill, and you walk along it. |
| <img src="docs/west.webp" alt="West window: a photo of plants in evening light"> | **West** is evening light and two or three uneven columns. |
| <img src="docs/tough.webp" alt="Hard to kill: a chart with green bars"> | **Hard to kill** is a chart. The longer the bar, the longer your holiday can be. |

The sixth, **Safe with pets**, also lists the plants we sell that are *not* safe. That seemed more useful than hiding them.

<br>

## Collections that fill themselves

WooCommerce does not have automatic collections. In this shop, every product has a "Plant" tab: which windows it likes, how often to water it, how long you can forget it, and whether the cat may chew it. When you save the plant, it moves into the right collections on its own.

<img src="docs/plant.webp" alt="A plant page with sizes, price and care facts" width="100%">

<br>

## Plants do not like cold vans

A plant that is happy at your window can still die on the way there. On every plant page you can type your postcode. The shop asks [postcodes.io](https://postcodes.io) where that is and [Open-Meteo](https://open-meteo.com) what the weather will be, then says: yes, yes with a heat pack, or better wait.

When an order arrives, the shop tells n8n. n8n checks the same weather and writes on the order how to pack it. Every morning it also looks for unpaid orders: one friendly reminder after a day, and after three days the plants go back on the shelf. Messages from the contact form are sorted too, with a draft answer that a person reads first.

If n8n or the weather is down, nothing gets lost. The order is saved first, and the shop tries again later.

<br>

## Where things are

| | |
|---|---|
| [`theme/mullion`](theme/mullion) | How the shop looks. The six collection pages are in `woocommerce/`, one file each |
| [`plugin/mullion-shop`](plugin/mullion-shop) | What it can do: plant details, collections, care guides, the contact form and an Elementor widget |
| [`plugin/mullion-delivery`](plugin/mullion-delivery) | The postcode check and the weather |
| [`plugin/mullion-automation`](plugin/mullion-automation) | The line between the shop and n8n: orders, unpaid orders and messages |
| [`n8n`](n8n) | The three workflows, without any keys |
| [`setup`](setup) | The settings, plants and pages, so the shop can be built again from nothing |
| [`web`](web) | A copy of every page that runs without a server |
| [`tools`](tools) | The script that makes that copy |

There is one page built with Elementor, [Plants for a bedroom](https://mullion-plants.vercel.app/bedroom/). It uses a small widget I added, so someone who never opens a code file can choose a window and drop real plants onto a page.

<br>

## About the live version

The live address shows the copy in `web`. Vercel does not run PHP, so orders, stock, accounts and the admin are in the WordPress version.

<br>

Photos are from Unsplash, most of them by [feey](https://unsplash.com/@feeypflanzen). The type is Familjen Grotesk, under the Open Font License. Code: GPL 2.0 or later, like WordPress.