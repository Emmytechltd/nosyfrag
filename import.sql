-- Nosyfrag E-Commerce - Sample Database Data
-- Import this file to populate sample products and categories

-- ============================================
-- CATEGORIES
-- ============================================

INSERT INTO categories (name, slug, description) VALUES
('Furniture', 'furniture', 'Premium furniture collection for modern living spaces'),
('Tables', 'tables', 'Elegant dining tables, coffee tables, and accent tables'),
('Scented Candles', 'candles', 'Hand-poured luxury scented candles with natural ingredients'),
('Perfumes', 'perfumes', 'Premium fragrance collection with exclusive scents');

-- ============================================
-- FURNITURE PRODUCTS
-- ============================================

INSERT INTO products (name, category_id, description, price, image, is_featured, stock) VALUES
(
    'Luxury Leather Sofa',
    1,
    'Premium leather sofa with contemporary design. Features comfortable seating for 3-4 people with elegant wooden legs. Perfect for modern living rooms.',
    450000.00,
    'assets/images/furniture-sofa.jpg',
    1,
    5
),
(
    'Elegant Armchair',
    1,
    'Beautifully crafted armchair upholstered in premium fabric. Ideal for reading corners or accent seating.',
    180000.00,
    'assets/images/furniture-chair.jpg',
    1,
    8
),
(
    'Walnut Bookshelf',
    1,
    'Solid walnut wood bookshelf with five shelves. Modern design suitable for any room décor.',
    220000.00,
    'assets/images/furniture-shelf.jpg',
    1,
    6
),
(
    'Bed Frame King Size',
    1,
    'Premium king-size bed frame with built-in storage. Crafted from solid oak wood with elegant finish.',
    550000.00,
    'assets/images/furniture-bed.jpg',
    1,
    3
);

-- ============================================
-- TABLE PRODUCTS
-- ============================================

INSERT INTO products (name, category_id, description, price, image, is_featured, stock) VALUES
(
    'Glass Top Dining Table',
    2,
    'Modern glass dining table with steel frame. Seats 6 people. Perfect for contemporary homes.',
    350000.00,
    'assets/images/table-dining.jpg',
    1,
    4
),
(
    'Wooden Coffee Table',
    2,
    'Rustic wooden coffee table with natural finish. Adds warmth to any living room.',
    120000.00,
    'assets/images/table-coffee.jpg',
    1,
    10
),
(
    'Marble Top Console Table',
    2,
    'Elegant marble top console table with brass accents. Perfect for entryways or accent areas.',
    280000.00,
    'assets/images/table-console.jpg',
    1,
    5
),
(
    'Accent Side Table',
    2,
    'Small side table in walnut finish. Versatile design works in bedrooms or living areas.',
    95000.00,
    'assets/images/table-side.jpg',
    1,
    12
);

-- ============================================
-- SCENTED CANDLES
-- ============================================

INSERT INTO products (name, category_id, description, price, image, is_featured, stock) VALUES
(
    'Rose Garden Candle',
    3,
    'Hand-poured candle with natural rose and green leaf fragrance. Burn time: 40 hours. Made with soy wax.',
    15000.00,
    'assets/images/candle-rose.jpg',
    1,
    25
),
(
    'Lavender Dreams Candle',
    3,
    'Relaxing lavender scent blended with vanilla. Perfect for creating a calm atmosphere. 50 hour burn time.',
    16000.00,
    'assets/images/candle-lavender.jpg',
    1,
    22
),
(
    'Ocean Breeze Candle',
    3,
    'Fresh oceanic scent with hints of sea salt and driftwood. Ideal for coastal-inspired homes.',
    14000.00,
    'assets/images/candle-ocean.jpg',
    1,
    18
),
(
    'Vanilla Cream Candle',
    3,
    'Luxurious vanilla and cream scent. A classic fragrance for any space. 45 hour burn time.',
    13500.00,
    'assets/images/candle-vanilla.jpg',
    1,
    30
),
(
    'Cinnamon Spice Candle',
    3,
    'Warm cinnamon and spice blend. Creates a cozy ambiance perfect for autumn and winter.',
    15500.00,
    'assets/images/candle-cinnamon.jpg',
    1,
    20
);

-- ============================================
-- PERFUMES
-- ============================================

INSERT INTO products (name, category_id, description, price, image, is_featured, stock) VALUES
(
    'Oud Elegance Perfume',
    4,
    'Luxurious oud-based perfume with floral notes. Long-lasting fragrance perfect for special occasions. 100ml.',
    48000.00,
    'assets/images/perfume-oud.jpg',
    1,
    10
),
(
    'Rose Essence Perfume',
    4,
    'Sophisticated rose perfume with subtle musk undertones. Elegant and timeless. 75ml.',
    35000.00,
    'assets/images/perfume-rose.jpg',
    1,
    15
),
(
    'Exotic Musk Perfume',
    4,
    'Mysterious blend of exotic musk, amber, and spices. Perfect for evening wear. 100ml.',
    52000.00,
    'assets/images/perfume-musk.jpg',
    1,
    8
),
(
    'Citrus Fresh Perfume',
    4,
    'Refreshing citrus and green notes. Ideal for daytime wear. Light and uplifting. 75ml.',
    32000.00,
    'assets/images/perfume-citrus.jpg',
    1,
    20
),
(
    'Floral Bouquet Perfume',
    4,
    'Beautiful blend of gardenia, jasmine, and iris. Romantic and feminine. 100ml.',
    45000.00,
    'assets/images/perfume-floral.jpg',
    1,
    12
),
(
    'Woody Ambiance Perfume',
    4,
    'Deep woody scent with sandalwood and cedar. Sophisticated and masculine. 100ml.',
    50000.00,
    'assets/images/perfume-woody.jpg',
    1,
    9
);

-- ============================================
-- ADDITIONAL FEATURED PRODUCTS
-- ============================================

INSERT INTO products (name, category_id, description, price, image, is_featured, stock) VALUES
(
    'Sectional Sofa Set',
    1,
    'Modular sectional sofa with premium fabric. Can be configured in multiple ways.',
    650000.00,
    'assets/images/furniture-sectional.jpg',
    1,
    2
),
(
    'Geometric Patterned Candle',
    3,
    'Decorative candle with geometric patterns. Contains multiple scent layers. 60 hour burn time.',
    18000.00,
    'assets/images/candle-geometric.jpg',
    1,
    16
);

-- ============================================
-- SAMPLE ORDERS (Optional)
-- ============================================

-- INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, delivery_address, total_amount, payment_method, payment_status, order_status) VALUES
-- ('ORD-ABC12345-20250110', 'Chioma Okonkwo', 'chioma@example.com', '+234 701 234 5678', '123 Lekki Road, Lagos', 175000.00, 'paystack', 'completed', 'shipped'),
-- ('ORD-DEF67890-20250109', 'Tunde Adelabu', 'tunde@example.com', '+234 702 345 6789', '456 VI Street, Lagos', 95000.00, 'bank_transfer', 'pending', 'processing');

-- ============================================
-- INDEXES FOR PERFORMANCE
-- ============================================

CREATE INDEX idx_category_slug ON categories(slug);
CREATE INDEX idx_product_category ON products(category_id);
CREATE INDEX idx_product_featured ON products(is_featured);
CREATE INDEX idx_order_status ON orders(order_status);
CREATE INDEX idx_order_email ON orders(customer_email);
