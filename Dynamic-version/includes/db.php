<?php
// includes/db.php
// SQLite Database Layer & Automatic Seeding for Coffee Creations

// Ensure the database directory exists
$dbDir = __DIR__ . '/../database';
if (!file_exists($dbDir)) {
    mkdir($dbDir, 0777, true);
}

$dbPath = $dbDir . '/coffee.db';
try {
    $pdo = new PDO("sqlite:" . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Create Tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id TEXT PRIMARY KEY,
        title TEXT NOT NULL,
        price INTEGER NOT NULL,
        roast TEXT NOT NULL,
        category TEXT,
        origin TEXT,
        notes TEXT, -- JSON string representation
        desc TEXT,
        aroma INTEGER,
        acid INTEGER,
        body INTEGER,
        image TEXT,
        grinds TEXT -- JSON string representation
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ref_id TEXT UNIQUE NOT NULL,
        customer_name TEXT NOT NULL,
        email TEXT NOT NULL,
        phone TEXT NOT NULL,
        zip TEXT NOT NULL,
        address TEXT NOT NULL,
        subtotal INTEGER NOT NULL,
        shipping INTEGER NOT NULL,
        tax INTEGER NOT NULL,
        total INTEGER NOT NULL,
        status TEXT NOT NULL DEFAULT 'Pending', -- Pending, Roasting, Dispatched, Completed
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER NOT NULL,
        product_id TEXT NOT NULL,
        title TEXT NOT NULL,
        price INTEGER NOT NULL,
        grind TEXT NOT NULL,
        quantity INTEGER NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL,
        subject TEXT NOT NULL,
        message TEXT NOT NULL,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    // Seed Products if table is empty
    $count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($count == 0) {
        $seedingProducts = [
            'dark-espresso' => [
                'title' => 'Dark Espresso',
                'price' => 899,
                'roast' => 'Dark',
                'category' => 'bestseller',
                'origin' => 'Single Origin Chikmagalur',
                'notes' => json_encode(['Dark Chocolate', 'Roasted Almond', 'Caramel']),
                'desc' => 'A bold, full-bodied dark roast featuring rich undertones of bitter dark chocolate, toasted nuts, and smoky caramelized sugars.',
                'aroma' => 90, 'acid' => 32, 'body' => 96,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCIMXYGH_OpimN12TGBGH5lqfeWKOvh6J-ubfN2Ko7QJ7FueuhrmWMKuZ1v62j0lUFfNfS7RU_QkJGmxEsYXqOiXzWmid0_FmHDextpN-_0VbxJQuVEcEc_G3ikz1UuGLPuNovuleTW1mcAh1N7AFmZAl4wjIb82byWnzcVXiv3C1AowHCxn1ZHzC4dzOv8hBBFQ1gBLhDyQF3bnaXR0hOq7ixqzvSCUYkfnZ-g_LgpFndQgK04r6VTd7xa7rARE8LIjAiwgcWjYiMW',
                'grinds' => json_encode(['Fine Espresso', 'Whole Bean', 'Medium Pour Over'])
            ],
            'hazelnut-brew' => [
                'title' => 'Hazelnut Brew',
                'price' => 999,
                'roast' => 'Medium',
                'category' => 'bestseller',
                'origin' => 'Araku Valley Organic',
                'notes' => json_encode(['Toasted Hazelnut', 'Brown Sugar', 'Nutmeg']),
                'desc' => 'A vibrant organic medium roast, layered with a smooth infusion of caramelized hazelnuts and sweet brown sugar.',
                'aroma' => 95, 'acid' => 52, 'body' => 72,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDe5Hn7MO7xp2EW7cNx5tzXoMm0BDRGLQlvNKf3KXwhARPLj8jfMbdorLWU-kV7cCULHTyMwneHzxPc_GsmEGvIZibZ5NHO70DT7CJYn1lbGUNqQtPNPgKnT2ZRAX8wvk0RDiCDTf1LxgqcmOX9X3yiWnS90gFDExPEY6RaEa6EtUyp-kmwbqrmx3Bexuc2QNF6zwKuZz656HgyaVN4GMBT8Rgg2I6flptAW5vxc-KbjomvvfCu7OLgrgMNqF5-Sn_fHapqLkqpeNRK',
                'grinds' => json_encode(['Medium Pour Over', 'Whole Bean', 'Coarse French Press'])
            ],
            'vanilla-french' => [
                'title' => 'French Vanilla',
                'price' => 999,
                'roast' => 'Medium-Dark',
                'category' => 'bestseller',
                'origin' => 'Nilgiris Highlands',
                'notes' => json_encode(['Madagascar Vanilla', 'Molasses', 'Sweet Cream']),
                'desc' => 'A premium, velvety French roast subtly layered with organic Madagascar vanilla bean extracts.',
                'aroma' => 98, 'acid' => 41, 'body' => 84,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCNcNn2A84In0OflnV_XzjZl4k5tv-CwtMrBnxKcyvDTJ7apO6psNipk2eSFvvUzh0dXzvUaN9VknvBX6YcyKC4VAnZTx-ItmNtK3A1hsiBfaN-D6P65VNIvF3FRCnuKgd4rgmPZQilbaiOLcMRciWJgUhR5YXoZhFBpcBLfQ2wRSPvSyu8foeC-Zar39Yj0CbtjiFDTOn3JLQ-hwoB3yy-rA5yEKqFfi-HT-zmXjA5u8dxPWRv2qzOjr321SNRL0bhyLChdcpKVA3O',
                'grinds' => json_encode(['French Press', 'Whole Bean', 'Medium Pour Over'])
            ],
            'pecan-pie' => [
                'title' => 'Pecan Pie Flavored Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'sweet',
                'origin' => 'Araku Valley Highlands',
                'notes' => json_encode(['Toasted Pecan', 'Molasses', 'Warm Butter']),
                'desc' => 'A spectacular, dessert-inspired medium roast. Captures the buttery, nutty goodness of toasted pecan halves blended with warm molasses and a golden brown crust note.',
                'aroma' => 96, 'acid' => 42, 'body' => 80,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Medium Pour Over', 'Whole Bean', 'Coarse French Press'])
            ],
            'turtle' => [
                'title' => 'Turtle Flavored Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'sweet',
                'origin' => 'Single Origin Chikmagalur',
                'notes' => json_encode(['Milk Chocolate', 'Gooey Caramel', 'Toasted Pecan']),
                'desc' => 'A luxurious chocolate and sweet caramel blend. Inspired by classic turtle chocolates, it balances fudge chocolate notes, sweet caramel syrup, and a toasted nut fragrance.',
                'aroma' => 94, 'acid' => 38, 'body' => 85,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Whole Bean', 'Medium Pour Over', 'Fine Espresso'])
            ],
            'mocha' => [
                'title' => 'Mocha Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium-Dark',
                'category' => 'chocolatey',
                'origin' => 'Nilgiris Estate',
                'notes' => json_encode(['Dark Fudge', 'Cocoa Nibs', 'Roasted Malt']),
                'desc' => 'A pure, rich blend crafted specifically for chocolate lovers. Velvety cocoa notes and deep roasted malt combine for an exceptionally smooth, heavy-bodied morning cup.',
                'aroma' => 92, 'acid' => 30, 'body' => 90,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Fine Espresso', 'Whole Bean', 'Medium Pour Over'])
            ],
            'pumpkin-spice' => [
                'title' => 'Organic Pumpkin Spice Coffee',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'sweet',
                'origin' => 'Araku Valley Organic',
                'notes' => json_encode(['Cinnamon', 'Clove Bark', 'Nutmeg Spice']),
                'desc' => 'A seasonal masterpiece. Organic coffee beans roasted slowly and blended with natural clove, warming cinnamon sticks, ginger, and nutmeg. Unbelievably comforting.',
                'aroma' => 98, 'acid' => 48, 'body' => 75,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Medium Pour Over', 'Whole Bean', 'French Press'])
            ],
            'caramel' => [
                'title' => 'Caramel Flavored Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'sweet',
                'origin' => 'Chikmagalur Highlands',
                'notes' => json_encode(['Creamy Caramel', 'Butterscotch', 'Brown Sugar']),
                'desc' => 'A warm, smooth classic. Naturally sweet butterscotch and caramelized brown sugar flavors are matched with select beans, yielding a silky, golden cream finish.',
                'aroma' => 95, 'acid' => 40, 'body' => 82,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Whole Bean', 'Medium Pour Over', 'Fine Espresso'])
            ],
            'cinnamon-hazelnut' => [
                'title' => 'Cinnamon Hazelnut Coffee',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'nutty',
                'origin' => 'Araku Valley Organic',
                'notes' => json_encode(['Cinnamon Spice', 'Toasted Hazelnut', 'Oak Wood']),
                'desc' => 'A warming and deeply satisfying combination. Newly grated cinnamon bark meets smooth toasted hazelnuts for a highly aromatic, balanced, and spicy-sweet morning ritual.',
                'aroma' => 97, 'acid' => 44, 'body' => 78,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Medium Pour Over', 'Whole Bean', 'Coarse French Press'])
            ],
            'cinnabun' => [
                'title' => 'Cinnabun Flavored Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'sweet',
                'origin' => 'Boutique Blend',
                'notes' => json_encode(['Cinnamon Roll', 'Cream Cheese Frosting', 'Vanilla']),
                'desc' => 'Recreate the magic of warm cinnamon buns straight from the oven. Infused with sweet vanilla bean frosting, caramelized brown sugar, and sweet cinnamon notes.',
                'aroma' => 99, 'acid' => 46, 'body' => 77,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Whole Bean', 'Medium Pour Over', 'French Press'])
            ],
            'chocolate-hazelnut-flavored-coffee-beans' => [
                'title' => 'Chocolate Hazelnut Coffee',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'nutty',
                'origin' => 'Nilgiris Highlands',
                'notes' => json_encode(['Cocoa Dust', 'Hazelnut Butter', 'Sweet Cream']),
                'desc' => 'The perfect gourmet pairing. Generous cocoa dust and warm hazelnut cream merge into a rich, Nutella-inspired premium blend that pair beautifully with milk.',
                'aroma' => 96, 'acid' => 38, 'body' => 84,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Whole Bean', 'Medium Pour Over', 'Fine Espresso'])
            ],
            'mexican-chocolate-1' => [
                'title' => 'Mexican Chocolate Coffee',
                'price' => 1599,
                'roast' => 'Medium-Dark',
                'category' => 'chocolatey',
                'origin' => 'Single Origin Chikmagalur',
                'notes' => json_encode(['Cocoa', 'Cinnamon Bark', 'Chili Spice']),
                'desc' => 'An exotic, mildly spicy gourmet experience. Rich, dark cocoa beans infused with warm cinnamon sticks and a subtle, lingering kick of chili spice for high depth.',
                'aroma' => 93, 'acid' => 40, 'body' => 88,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Fine Espresso', 'Whole Bean', 'Medium Pour Over'])
            ],
            'hazelnut' => [
                'title' => 'Hazelnut Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'nutty',
                'origin' => 'Araku Valley Organic',
                'notes' => json_encode(['Hazelnut Praline', 'Toasted Oak', 'Vanilla']),
                'desc' => 'A pristine hazelnut classic. Beautiful organic medium roast beans infused with natural roasted hazelnut praline oils, delivering a rich, buttery, and woody aroma.',
                'aroma' => 95, 'acid' => 52, 'body' => 72,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Medium Pour Over', 'Whole Bean', 'Coarse French Press'])
            ],
            'french-vanilla' => [
                'title' => 'French Vanilla Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'sweet',
                'origin' => 'Nilgiris Highlands',
                'notes' => json_encode(['Vanilla Custard', 'Molasses', 'White Sugar']),
                'desc' => 'Elegant, velvety, and timeless. Premium beans roasted softly and infused with high-end Madagascar vanilla bean extracts for a creamy, smooth finish.',
                'aroma' => 98, 'acid' => 41, 'body' => 84,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['French Press', 'Whole Bean', 'Medium Pour Over'])
            ],
            'mint' => [
                'title' => 'Mint Flavored Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'chocolatey',
                'origin' => 'Boutique House Blend',
                'notes' => json_encode(['Peppermint Leaf', 'Sweet Cocoa', 'Vanilla Cream']),
                'desc' => 'A crisp, cooling sensation. Refreshing peppermint leaf highlights a smooth, sweet chocolatey medium roast. Perfect as an iced drip coffee on warm afternoons.',
                'aroma' => 94, 'acid' => 45, 'body' => 80,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Whole Bean', 'Medium Pour Over', 'Fine Espresso'])
            ],
            'candy-cane' => [
                'title' => 'Candy Cane Coffee Beans',
                'price' => 1599,
                'roast' => 'Medium',
                'category' => 'sweet',
                'origin' => 'Holiday Selection',
                'notes' => json_encode(['Candy Cane Swirl', 'Peppermint Twist', 'Sugar']),
                'desc' => 'A holiday favorite. Captures the festive, sweet taste of peppermint candy cane cane sugar swirled into a perfectly balanced organic medium roast.',
                'aroma' => 96, 'acid' => 43, 'body' => 76,
                'image' => 'https://coffeecreationsofficial.com/cdn/shop/files/productcoffe_533x.jpg?v=1764357552',
                'grinds' => json_encode(['Whole Bean', 'Medium Pour Over', 'French Press'])
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO products (id, title, price, roast, category, origin, notes, desc, aroma, acid, body, image, grinds) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($seedingProducts as $id => $p) {
            $stmt->execute([
                $id,
                $p['title'],
                $p['price'],
                $p['roast'],
                $p['category'],
                $p['origin'],
                $p['notes'],
                $p['desc'],
                $p['aroma'],
                $p['acid'],
                $p['body'],
                $p['image'],
                $p['grinds']
            ]);
        }
    }
} catch (PDOException $e) {
    die("Database failure: " . $e->getMessage());
}
