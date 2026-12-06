<?php

namespace Database\Seeders;

class Catalog
{
    /**
     * @return array<string, array{description: string, image: string, products: array<int, array{name: string, price: int, compare_price: int|null, stock: int, description: string, is_active: bool}>}>
     */
    public static function categories(): array
    {
        return [
            'Grocery' => [
                'description' => 'Everyday groceries and pantry staples priced for Bangladesh kitchens.',
                'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80',
                'products' => self::grocery(),
            ],
            'Fashion' => [
                'description' => 'Shoes, bags, and accessories for daily style.',
                'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1200&q=80',
                'products' => self::fashion(),
            ],
            'Clothing' => [
                'description' => 'Apparel for men, women, and kids, with sizes called out in the name.',
                'image' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1200&q=80',
                'products' => self::clothing(),
            ],
            'Organic Food' => [
                'description' => 'Certified-style organic pantry foods with clean ingredient lists.',
                'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1200&q=80',
                'products' => self::organic(),
            ],
            'Electronics' => [
                'description' => 'Laptops, monitors, and desk electronics for home and office.',
                'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1200&q=80',
                'products' => self::electronics(),
            ],
            'Gadgets' => [
                'description' => 'Wearables, audio, and small smart devices.',
                'image' => 'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=1200&q=80',
                'products' => self::gadgets(),
            ],
        ];
    }

    /**
     * One unique Unsplash photo id per catalog product, in category order.
     *
     * @return array<int, string>
     */
    public static function photos(): array
    {
        return [
            '1560806887-1e4cd0b6cbd6', '1571771894821-ce9b6c11b08e', '1547514701-42782101795e', '1518977676601-b53f82aba655',
            '1508747707618-8165ac6813a4', '1546470427-e26264be0b0b', '1586201375761-83865001e31c', '1516684669134-de6f7d473a0a',
            '1474979266404-7eaacbcd87c5', '1550583724-b2692b85b150', '1518568814500-bf0dd8d6a5d2', '1587049352846-4a222e784d38',
            '1518112166137-1f0c0c0c0c0a', '1497534446932-c925b458314e', '1504754524776-8f4f37790ca0', '1558961363-fa8fdf82db35',
            '1517686469429-8bdb88b9f907', '1607623814075-e51df1bdc82f', '1519708227418-c8fd9a32b7a2', '1534604973900-c43ab4c2e0ab',
            '1567620905732-2d1ec7ab7445', '1482049016688-2d3e1b311543',
            '1491553895911-0055eca6402d', '1542291026-7eec264c27ff', '1543163521-1bf539c55dd2', '1590874103328-eac38a683ce7',
            '1627123424574-724758594e93', '1511499767150-a48a237f0083', '1572635196237-14b3f281503f', '1553062407-98eeb64c6a62',
            '1601924994987-69e26d50dc26', '1523170335258-f5ed11844a49', '1524805444758-089113d87c5c', '1525966222134-fcfa99b8ae77',
            '1441986300917-64674bd600d8', '1445205170230-053b83016050', '1515886657613-9f3515b0c78f', '1539109136881-3be0616acf4b',
            '1558769132-cb1aea458c5e', '1467043237213-65f2da53396f', '1479064555552-3ef4979f8908', '1523381210434-271e8be1f52b',
            '1521572163474-6864f9cf17ab', '1576566588028-4147f3842f27',
            '1581655353564-df123a1eb820', '1596755094514-f87e34085b2c', '1603252109303-2751441dd157', '1594938291221-94f18cbb5660',
            '1617137968427-85924c800a22', '1618354691373-d851c5c3a990', '1434389677669-e08b4cac3105', '1562157873-818bc0726f68',
            '1525507119028-ed4c629a60a3', '1496747611176-843222e1e57c', '1515372039744-b8f02a3ae446', '1595777457583-95e059d581b8',
            '1572804013309-59a88b7e92f1', '1469334031218-e382a71b716b', '1487222477894-8943e31ef7b2', '1507679799987-c73779587ccf',
            '1593032465175-481ac7f401a0', '1556905055-8f358a7a47b2', '1578587018452-892bacefd3f2', '1620799140408-edc6dcb6d633',
            '1583743814966-8936f5b7be1a', '1578932750294-68fe5996c1d0',
            '1540420773420-3366772f4999', '1512621776951-a57141f2eefd', '1490818387583-1baba5e638af', '1567306226416-28f0efdc88ce',
            '1601004890684-d8cbf643f5f2', '1576045057995-568f588f82fb', '1511690656952-34342bb7c2f2', '1464226184884-fa280b87c399',
            '1596040033229-a9821ebd058d', '1488477181946-6428a0291777', '1563636619-e9143da7973b', '1498654896293-37aacf113fd9',
            '1604503468506-a8da13d82791', '1551183053-bf91a1d81141', '1506807803485-9d0c0b0b0c0d', '1516684739650-91d2b0c0c0c0',
            '1478144592103-25e218a04891', '1497534446932-c925b458314f', '1414235077428-338989a2e8c0', '1432139555190-58524dae6a55',
            '1467003909585-2f8a72700288', '1504674900247-0877df9cc836',
            '1517336714731-489689fd1ca8', '1496181133206-80ce9b88a853', '1484788984921-03950022c9ef', '1511385348-a52b4a160dc2',
            '1498050108023-c5249f4df085', '1531297484001-80022131f5a1', '1525547719571-a2d4ac8945e2', '1518770660439-4636190af475',
            '1550009158-9ebf69173e03', '1527443224154-c4a3942d3acf', '1511467687858-23d96c32e4ae', '1587829741301-dc798b83add3',
            '1527814050087-3793815479db', '1615663245857-ac93bb7c39e7', '1527864550417-7fd91fc51a46', '1593640408182-31c70c8268f5',
            '1544244015-0df4b3ffc6b0', '1511707171634-5f897ff02aa9', '1510557880182-3d4d3cba35a5', '1592899677977-9c10ca588bbd',
            '1580910051074-3eb694886505', '1561154464-82e9adf32764',
            '1546868871-7041f2a55e12', '1523275335684-37898b6baf30', '1434494878577-86c23bcb06b9', '1508685096489-7aacd43bd3b1',
            '1579586337278-3befd40fd17a', '1434493789847-2f02dc6ca35d', '1484704849700-f032a568e944', '1505740420928-5e560c06d30e',
            '1546435770-a3e426bf472b', '1608043152269-423dbba4e7e1', '1590658268037-6bf12165a8df', '1572569511254-d8f925fe2cbb',
            '1583394838336-acd977736f90', '1606220945770-b5b6c2c55bf1', '1545454675-3531b543be5d', '1593305841991-05c297ba4575',
            '1558002038-1055907df827', '1513506003901-1e6a229e2d15', '1507473885765-e6ed057f782c', '1565814329452-e1efa11c5b89',
            '1478720568477-152d9b164e26', '1585338107529-28b0b0b0b0b1',
        ];
    }

    /**
     * @param  array{0: string, 1: int, 2: int|null, 3: int, 4: string, 5?: bool}  $row
     * @return array{name: string, price: int, compare_price: int|null, stock: int, description: string, is_active: bool}
     */
    private static function item(array $row): array
    {
        return [
            'name' => $row[0],
            'price' => $row[1],
            'compare_price' => $row[2],
            'stock' => $row[3],
            'description' => $row[4],
            'is_active' => $row[5] ?? true,
        ];
    }

    /**
     * @param  array<int, array{0: string, 1: int, 2: int|null, 3: int, 4: string, 5?: bool}>  $rows
     * @return array<int, array{name: string, price: int, compare_price: int|null, stock: int, description: string, is_active: bool}>
     */
    private static function items(array $rows): array
    {
        return array_map(fn (array $row) => self::item($row), $rows);
    }

    private static function grocery(): array
    {
        return self::items([
            ['Fresh Red Apple (1kg)', 180, 220, 80, 'Crisp red apples sold by the kilogram, washed and bagged for snacking or fruit chaat.'],
            ['Ripe Banana (1 Dozen)', 120, 150, 90, 'Naturally ripened bananas, one dozen. Sweet enough for breakfast or a quick tiffin.'],
            ['Sweet Malta Orange (1kg)', 160, null, 45, 'Juicy malta oranges priced per kilogram. Good for fresh juice through the week.'],
            ['Fresh Potato (1kg)', 45, null, 120, 'Firm table potatoes for curry, mash, and fries. Sold loose by the kilogram.'],
            ['Red Onion (1kg)', 70, 90, 100, 'Pungent red onions, the base of most Bangladeshi gravies. Packed in a breathable net.'],
            ['Ripe Tomato (1kg)', 80, null, 60, 'Ripe local tomatoes with a bright flavour for salad, daal, and jhol.'],
            ['Nazirshail Rice 5kg', 720, 850, 40, 'Aged Nazirshail rice, 5kg bag. Long grains that stay separate after cooking.'],
            ['Premium Masoor Dal 1kg', 160, 190, 55, 'Split red lentils, cleaned and stone-picked. A 1kg pantry pack for everyday daal.'],
            ['Soybean Cooking Oil 2L', 420, null, 48, 'Refined soybean oil in a 2 litre bottle for frying, tadka, and everyday cooking.'],
            ['Pasteurized Milk 1L', 95, null, 70, 'Full-cream pasteurized milk, 1 litre. Keep chilled and use within the printed date.'],
            ['Farm Eggs 12pcs', 170, 190, 36, 'Farm brown eggs, pack of 12. Suitable for omelette, baking, and boiled snacks.'],
            ['White Sugar 1kg', 130, null, 85, 'Fine white sugar, 1kg pouch, for tea, payesh, and baking.'],
            ['Iodized Salt 1kg', 40, null, 110, 'Iodized table salt in a sealed 1kg pack for daily cooking.'],
            ['Maida Flour 1kg', 75, null, 65, 'Refined maida for paratha, cakes, and snacks. 1kg resealable pack.'],
            ['Mirzapore Black Tea 400g', 280, 320, 22, 'Strong black tea, 400g carton. Brews a deep cup with milk and sugar.'],
            ['Premium Wheat Atta 2kg', 165, null, 28, 'Stone-ground style wheat atta, 2kg, for soft ruti. Listed in the catalog but currently hidden from the storefront.', false],
            ['Energy Biscuits 300g', 60, null, 4, 'Crunchy glucose biscuits, 300g family pack. A low-stock tiffin staple.'],
            ['Durum Pasta 400g', 90, 110, 2, 'Durum wheat pasta, 400g. Boils in about ten minutes and holds sauce well.'],
            ['Mixed Spice Powder 100g', 55, null, 1, 'A small 100g jar of blended curry spice. Only a single jar remains.'],
            ['Hilsa Fish 1kg', 1800, 2100, 0, 'Whole hilsa, about 1kg, cleaned on request at delivery. Currently out of stock.'],
            ['Broiler Chicken 1kg', 280, null, 0, 'Skinless broiler chicken, cut into curry pieces. Sold out until the next morning batch.'],
            ['Mango Juice 1L', 140, 160, 0, 'Pulp mango drink, 1 litre bottle. The current lot is finished.'],
        ]);
    }

    private static function fashion(): array
    {
        return self::items([
            ['Womens Casual Shirt Dress', 2450, 2890, 24, 'A cotton shirt dress with a relaxed fit, side pockets, and a self-belt. Easy office-to-evening piece.'],
            ['Mens Linen Casual Set', 3290, 3890, 18, 'Lightweight linen shirt and trouser set for humid days. Breathable cloth, regular fit.'],
            ['Summer Printed Co-ord', 2190, null, 30, 'Matching printed top and trouser co-ord from the summer drop. Soft viscose, machine wash cold.'],
            ['Womens Tote Handbag', 1890, 2290, 22, 'Structured everyday tote with an inner zip pocket. Fits a wallet, phone, and a small water bottle.'],
            ['Brown Leather Wallet', 890, 1100, 40, 'Bifold leather wallet with six card slots and a note compartment. Edge-painted finish.'],
            ['Aviator Sunglasses', 1200, 1500, 26, 'Metal aviator sunglasses with UV400 lenses. Comes with a soft pouch.'],
            ['Classic Leather Belt', 950, 1200, 35, 'Full-grain leather belt, 3.5cm, with a brushed silver buckle. Fits waist 30 to 36.'],
            ['Cotton Print Scarf', 650, null, 42, 'Light cotton scarf with a small block print. Works as a hijab accent or a bag tie.'],
            ['Ladies Block Sandals', 1650, 1990, 16, 'Low block-heel sandals with a cushioned footbed. Suitable for long walks in the city.'],
            ['Mens Casual Sneakers', 2790, 3290, 20, 'Everyday sneakers with a rubber sole and canvas upper. True to size.'],
            ['Gold-Tone Fashion Earrings', 450, null, 55, 'Small gold-tone drop earrings for casual outfits. Nickel-free posts.'],
            ['Canvas Crossbody Bag', 1450, 1750, 19, 'Compact crossbody with an adjustable strap and a magnetic flap. Hands-free for markets and class.'],
            ['Womens Cat-Eye Sunglasses', 1350, null, 14, 'Cat-eye frame with dark gradient lenses. A sharper look than the classic aviator.'],
            ['Mens Canvas Slip-Ons', 1590, 1890, 21, 'No-lace canvas slip-ons for weekends. Flexible sole and a padded collar.'],
            ['Silk Evening Clutch', 2100, 2490, 12, 'A small silk clutch for weddings and dinners. Detachable chain strap included.'],
            ['Beaded Bracelet Set', 390, null, 33, 'Set of three beaded bracelets. Kept in the admin catalog and turned off on the storefront.', false],
            ['Straw Sun Hat', 780, 950, 3, 'Wide-brim straw hat for sunny commutes. Only three pieces left in the natural colour.'],
            ['Nylon Belt Bag', 990, null, 5, 'Hands-free nylon belt bag with a water-resistant finish. Five left.'],
            ['Pearl Hair Clips', 250, null, 1, 'A pair of pearl hair clips. Last piece in stock.'],
            ['Leather Loafers', 3490, 3990, 0, 'Penny loafers in smooth leather. This size run is sold out.'],
            ['Wool Winter Scarf', 1150, null, 0, 'Soft wool-blend scarf for cooler evenings. Out of stock until the next import.'],
            ['Studded Party Heels', 2890, 3400, 0, 'Evening heels with a slim heel and small studs. Currently unavailable.'],
        ]);
    }

    private static function clothing(): array
    {
        return self::items([
            ['Mens Polo T-Shirt Navy M', 890, 1090, 48, 'Pique cotton polo in navy, size M. Two-button placket and a ribbed collar.'],
            ['Mens Formal Shirt White L', 1450, 1750, 32, 'Cotton formal shirt, white, size L. Spread collar, suitable for office wear.'],
            ['Womens Cotton Kurti Maroon M', 1290, null, 36, 'Straight-cut cotton kurti in maroon, size M. Side slits and three-quarter sleeves.'],
            ['Slim Denim Jeans Blue 32', 1890, 2290, 28, 'Stretch denim jeans, mid blue, waist 32. Slim through the leg with a 32 inch inseam.'],
            ['Cotton Crew T-Shirt Black L', 499, 699, 80, 'Heavyweight cotton crew neck, black, size L. Pre-shrunk and double-stitched at the hem.'],
            ['Fleece Hoodie Grey XL', 1650, 1990, 24, 'Brushed fleece hoodie, heather grey, size XL. Kangaroo pocket and a lined hood.'],
            ['Campus Sweatshirt Olive M', 1390, null, 30, 'Crewneck sweatshirt in olive, size M. Soft fleece inside, plain chest for everyday wear.'],
            ['Cotton Panjabi Cream L', 1890, 2200, 22, 'Cotton panjabi, cream, size L. Mandarin collar and white embroidery at the placket. Eid and Friday wear.'],
            ['Salwar Kameez Set Teal M', 2490, 2890, 18, 'Three-piece salwar kameez in teal, size M. Includes kameez, salwar, and a chiffon dupatta.'],
            ['Kids Graphic Tee Yellow 6Y', 450, null, 40, 'Cotton kids t-shirt, yellow, age 6 to 7. Soft print that stays flat after washing.'],
            ['Mens Sportswear Set Black L', 2190, 2590, 16, 'Moisture-wicking tee and short set, black, size L. For jogging and indoor training.'],
            ['Light Bomber Jacket Khaki M', 2590, 2990, 14, 'Lightweight bomber, khaki, size M. Rib cuffs and a zip front for mild evenings.'],
            ['Womens Full-Length Leggings M', 790, null, 44, 'Opaque cotton-blend leggings, charcoal, size M. High waist and a 27 inch inseam.'],
            ['Linen Casual Shirt Sky L', 1550, 1850, 20, 'Breathable linen shirt, sky blue, size L. Camp collar, worn open or buttoned.'],
            ['Boys School Polo Red 8Y', 690, 850, 26, 'School polo in red, age 8 to 9. Durable pique with a reinforced collar.'],
            ['Wool Cardigan Beige M', 1790, null, 19, 'Buttoned wool-blend cardigan, beige, size M. Hidden from the shop while the lot is recounted.', false],
            ['Denim Shorts Blue 30', 990, 1200, 2, 'Denim shorts, mid blue, waist 30. Two pairs left.'],
            ['Packable Rain Jacket Navy L', 1490, null, 5, 'Thin rain jacket, navy, size L. Packs into its own pocket. Five left.'],
            ['Cotton Ankle Socks 3 Pairs', 220, null, 1, 'Cushioned ankle socks, pack of three, shoe size 40 to 44. Last pack.'],
            ['Winter Puffer Coat Black XL', 3990, 4590, 0, 'Quilted puffer coat, black, size XL. Sold out for this season.'],
            ['Handloom Silk Saree Red', 6500, 7200, 0, 'Handloom silk saree in red with a narrow gold border. Out of stock.'],
            ['Track Pants Grey L', 890, null, 0, 'Tapered track pants, grey, size L. This size is finished.'],
        ]);
    }

    private static function organic(): array
    {
        return self::items([
            ['Organic Brown Rice 2kg', 420, 480, 34, 'Unpolished brown rice, 2kg. Nutty grain that works for lunch plates and khichuri.'],
            ['Organic Wildflower Honey 500g', 780, 920, 40, 'Raw wildflower honey, 500g jar. Thick set, no added sugar.'],
            ['Organic Green Tea 100g', 320, null, 50, 'Loose green tea, 100g tin. Light, grassy cup without milk.'],
            ['Organic Turmeric Powder 200g', 180, 220, 60, 'Ground turmeric from dried fingers, 200g. Bright colour for daal and milk.'],
            ['Organic Mustard Oil 1L', 390, 450, 28, 'Cold-pressed mustard oil, 1 litre. Sharp aroma for bhorta and fish.'],
            ['Organic Medjool Dates 500g', 650, 740, 22, 'Soft medjool dates, 500g box. A richer alternative to regular dates for iftar.'],
            ['Organic Almonds 250g', 480, 560, 30, 'Whole almonds, 250g. Raw, not fried, for soaking or snacking.'],
            ['Organic Cashews 250g', 520, null, 26, 'Whole cashews, 250g pouch. Lightly dried, no added salt.'],
            ['Organic Virgin Coconut Oil 500ml', 540, 620, 18, 'Virgin coconut oil, 500ml. For cooking on low heat or as a hair oil.'],
            ['Organic Masoor Lentils 1kg', 210, null, 44, 'Organic red lentils, 1kg. Rinsed and split, cooks faster than whole masoor.'],
            ['Organic Chia Seeds 250g', 360, 420, 24, 'Black chia seeds, 250g. Stir into yogurt, oats, or a glass of water.'],
            ['Organic Rolled Oats 1kg', 340, null, 38, 'Whole rolled oats, 1kg. For porridge and homemade granola.'],
            ['Organic Jaggery 500g', 160, 190, 42, 'Block jaggery crushed into a 500g pack. Less processed than white sugar.'],
            ['Organic Flaxseed 250g', 220, null, 33, 'Whole flaxseed, 250g. Grind before eating so the body can use it.'],
            ['Organic Peanut Butter 340g', 380, 440, 20, 'Peanuts-only butter, 340g jar. No palm oil. Stir the oil back in.'],
            ['Organic Quinoa 500g', 690, null, 16, 'White quinoa, 500g. Rinse before boiling. Hidden from the storefront for a label reprint.', false],
            ['Organic Dried Mango 200g', 280, 330, 4, 'Unsulphured dried mango slices, 200g. Four packs left.'],
            ['Organic Black Pepper 100g', 240, null, 2, 'Whole black peppercorns, 100g. Two tins left.'],
            ['Organic Apple Cider Vinegar 500ml', 310, 360, 3, 'Unfiltered apple cider vinegar with the mother, 500ml. Three bottles left.'],
            ['Organic Ghee 400g', 890, 980, 0, 'Cow ghee from organic milk, 400g tin. Out of stock.'],
            ['Organic Walnuts 250g', 560, null, 0, 'Halved walnuts, 250g. The current lot is sold out.'],
            ['Organic Herbal Mix 150g', 270, 310, 0, 'A caffeine-free herbal mix of tulsi and lemongrass, 150g. Finished.'],
        ]);
    }

    private static function electronics(): array
    {
        return self::items([
            ['Student Laptop 15.6 inch', 52900, 57900, 12, '15.6 inch laptop with 8GB RAM and a 512GB SSD. Enough for class, browsing, and light sheets.'],
            ['24 Inch IPS Monitor', 14500, 16900, 18, '24 inch IPS panel, 1080p, with HDMI and a slim stand. Comfortable for long study hours.'],
            ['Full-Size USB Keyboard', 1450, null, 40, 'Quiet membrane keyboard, full size, with a Bangla-ready layout via the OS. USB-A cable included.'],
            ['Wireless Optical Mouse', 890, 1100, 55, '2.4GHz optical mouse with a nano receiver. One AA battery lasts about three months.'],
            ['Tactile Mechanical Keyboard', 4590, 5290, 16, 'Tactile switches, compact layout, white backlight. For typing and light gaming.'],
            ['Bookshelf Bluetooth Speaker', 3490, 3990, 20, 'A small bookshelf speaker with Bluetooth 5 and an aux input. Fills a bedroom, not a hall.'],
            ['20000mAh Power Bank', 1890, 2290, 30, '20000mAh power bank with two USB outputs. Charges a phone about four times.'],
            ['Dual-Band Wi-Fi Router', 2750, null, 22, 'Dual-band router for a 2 or 3 room flat. Two external antennas and a guest network.'],
            ['All-in-One Inkjet Printer', 8990, 9990, 10, 'Print, scan, and copy. Uses separate colour tanks so a single empty colour is cheaper to refill.'],
            ['512GB SATA SSD', 4200, 4800, 25, '2.5 inch SATA SSD, 512GB. A direct upgrade for older laptops that still use a hard drive.'],
            ['1TB External Hard Drive', 5490, null, 14, 'Portable 1TB drive, USB 3. Bus-powered, no adapter. For photo and class backups.'],
            ['1080p USB Webcam', 2490, 2890, 19, '1080p webcam with a clip for a laptop lid or monitor. Built-in microphone.'],
            ['4-Port USB 3 Hub', 990, null, 48, 'Bus-powered USB 3 hub, four ports. Adds ports to thin laptops that only have USB-C via an adapter.'],
            ['Aluminium Monitor Stand', 1650, 1950, 17, 'Aluminium riser that lifts a monitor and leaves room for a keyboard underneath.'],
            ['Wireless Presenter Remote', 1250, null, 21, 'Presentation clicker with a laser pointer and a USB receiver. Range about 10 metres.'],
            ['Portable Document Scanner', 11200, null, 8, 'Sheet-fed document scanner. Turned off on the storefront while firmware is checked.', false],
            ['Laptop Cooling Pad', 1150, 1400, 3, 'Dual-fan cooling pad for 15 inch laptops. Three left.'],
            ['HDMI Cable 2m', 450, null, 5, 'HDMI 2.0 cable, 2 metres. Five pieces left on the shelf.'],
            ['Surge Protector Strip', 780, 950, 2, 'Four-socket surge strip with a 1.5 metre cord. Two left.'],
            ['Colour Laser Printer', 28900, 31900, 0, 'Colour laser for a small office. Out of stock.'],
            ['27 Inch 4K Monitor', 32900, 36900, 0, '27 inch 4K IPS monitor. This shipment is sold out.'],
            ['Gaming Laptop 16 inch', 98500, 109000, 0, '16 inch gaming laptop with a dedicated graphics chip. None left to sell.'],
        ]);
    }

    private static function gadgets(): array
    {
        return self::items([
            ['Sport Smart Watch', 5490, 6290, 14, 'Sports watch with heart-rate, steps, and a 7-day battery claim. Pairs with Android and iPhone.'],
            ['Wireless Earbuds with Case', 2490, 3190, 22, 'In-ear Bluetooth earbuds with a charging case. About 4 hours per charge, more with the case.'],
            ['Over-Ear Bluetooth Headphones', 3290, 3990, 18, 'Over-ear headphones with cushioned pads and a fold-flat hinge. For calls and music.'],
            ['RGB Gaming Mouse', 1890, 2290, 28, 'Lightweight gaming mouse with adjustable DPI and a software-free DPI button.'],
            ['Colour Smart LED Bulb', 690, null, 60, 'E27 smart bulb, warm to cool white plus colour. Works on 2.4GHz Wi-Fi.'],
            ['Fitness Tracker Band', 2190, null, 26, 'Slim band for steps, sleep, and notifications. Five-day battery in normal use.'],
            ['Mini Portable Speaker', 1590, 1890, 32, 'Palm-size Bluetooth speaker with a carabiner. Loud enough for a desk, not a party.'],
            ['6-in-1 USB-C Hub', 2450, 2890, 15, 'USB-C hub with HDMI, two USB-A ports, SD card, and power delivery passthrough.'],
            ['15W Wireless Charger', 1290, 1550, 24, 'Qi wireless pad, up to 15W on supported phones. Includes a USB-C cable, not a wall adapter.'],
            ['Bluetooth Game Controller', 2790, null, 12, 'Controller for mobile and PC over Bluetooth. Rechargeable battery and a phone clip in the box.'],
            ['Smart Plug Twin Pack', 1650, 1950, 20, 'Two Wi-Fi smart plugs for fans and lamps. Schedule on and off from a phone.'],
            ['Mini LED Projector', 8990, 9990, 8, 'Compact LED projector for a dim room. HDMI and a phone mirroring app. Not a daylight projector.'],
            ['Neckband Earphones', 990, null, 36, 'Magnetic neckband earphones with a 10 hour battery claim. Flexible for commuting.'],
            ['Clip-On Phone Lens Kit', 850, 1050, 19, 'Wide and macro clip lenses for a phone camera. Fits most phones with the included clamp.'],
            ['Digital Kitchen Scale', 750, null, 27, '5kg kitchen scale, 1 gram steps. Tare button and a stainless platform.'],
            ['Smart Door Sensor', 1450, null, 11, 'Door and window contact sensor. Hidden from the shop until the app listing is updated.', false],
            ['LED Desk Ring Light', 1350, 1600, 4, '8 inch ring light with a desk clamp and three brightness steps. Four left.'],
            ['Compact Power Bank 10000mAh', 1150, null, 1, 'Slim 10000mAh bank that fits a jeans pocket. Last unit.'],
            ['Wireless Number Pad', 1450, 1750, 5, 'Bluetooth number pad for laptops that skipped the numpad. Five left.'],
            ['Action Camera Gimbal', 7490, 8200, 0, '3-axis gimbal for a small action camera. Out of stock.'],
            ['Smart Air Quality Monitor', 4290, null, 0, 'Desk monitor for temperature, humidity, and a basic air reading. Sold out.'],
            ['Foldable Bluetooth Keyboard', 1890, 2200, 0, 'Foldable keyboard for a tablet. This colour is finished.'],
        ]);
    }
}
