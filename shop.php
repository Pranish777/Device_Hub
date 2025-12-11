<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/wishlist_cart.php';

// Get all products
$select_all_products = $conn->prepare("SELECT * FROM `products` ORDER BY id DESC");
$select_all_products->execute();
$all_products = $select_all_products->fetchAll(PDO::FETCH_ASSOC);

// Get product count for each category
function countProductsByCategory($products, $category_keywords) {
    $count = 0;
    foreach ($products as $product) {
        $name = strtolower($product['name']);
        foreach ($category_keywords as $keyword) {
            if (strpos($name, $keyword) !== false) {
                $count++;
                break; // Count product only once per category
            }
        }
    }
    return $count;
}

// Define category keywords
$category_keywords = [
    'mobile' => ['iphone', 'samsung', 'mobile', 'phone', 'smartphone', 'android', 'ios'],
    'laptop' => ['laptop', 'macbook', 'notebook', 'ultrabook', 'chromebook', 'dell', 'hp', 'lenovo'],
    'accessories' => ['headphone', 'earphone', 'charger', 'case', 'cover', 'protector', 'cable', 'adapter'],
    'audio' => ['speaker', 'audio', 'sound', 'earbud', 'headset', 'airpod', 'wireless', 'bluetooth'],
    'gaming' => ['gaming', 'game', 'controller', 'console', 'playstation', 'xbox', 'nintendo', 'gamer']
];

// Get counts for each category
$category_counts = [
    'all' => count($all_products),
    'mobile' => countProductsByCategory($all_products, $category_keywords['mobile']),
    'laptop' => countProductsByCategory($all_products, $category_keywords['laptop']),
    'accessories' => countProductsByCategory($all_products, $category_keywords['accessories']),
    'audio' => countProductsByCategory($all_products, $category_keywords['audio']),
    'gaming' => countProductsByCategory($all_products, $category_keywords['gaming'])
];

// Get selected category from URL
$current_category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Filter products for selected category
if ($current_category === 'all') {
    $display_products = $all_products;
} else {
    $display_products = [];
    foreach ($all_products as $product) {
        $name = strtolower($product['name']);
        $keywords = $category_keywords[$current_category] ?? [];
        foreach ($keywords as $keyword) {
            if (strpos($name, $keyword) !== false) {
                $display_products[] = $product;
                break;
            }
        }
    }
}

// Get max price for price range
$max_price = 0;
foreach ($display_products as $product) {
    if ($product['price'] > $max_price) {
        $max_price = $product['price'];
    }
}
if ($max_price === 0) {
    $max_price = 100000; // Default max price if no products
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop - Explore Our Products</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <!-- shop page specific styles -->
   <style>
        .shop-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        /* Sidebar Styles */
        .shop-sidebar {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .sidebar-title {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #3498db;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-title i {
            color: #3498db;
        }
        
        .categories-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }
        
        .categories-list li {
            margin-bottom: 10px;
        }
        
        .categories-list a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #34495e;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .categories-list a:hover,
        .categories-list a.active {
            background: #e8f4fc;
            color: #3498db;
            transform: translateX(5px);
        }
        
        .categories-list a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .category-count {
            margin-left: auto;
            font-size: 1.2rem;
            background: #f1f2f6;
            padding: 2px 8px;
            border-radius: 10px;
            min-width: 30px;
            text-align: center;
        }
        
        .categories-list a.active .category-count {
            background: #3498db;
            color: white;
        }
        
        /* FIXED PRICE RANGE STYLES */
        .filter-section {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .filter-title {
            font-size: 1.6rem;
            color: #2c3e50;
            margin-bottom: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .price-range-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
        }
        
        .price-labels {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1.2rem;
            color: #6c757d;
            font-weight: 500;
        }
        
        .price-range-slider {
            width: 100%;
            height: 5px;
            background: #ddd;
            border-radius: 5px;
            outline: none;
            -webkit-appearance: none;
            margin-bottom: 20px;
        }
        
        .price-range-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #3498db;
            cursor: pointer;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .price-inputs-container {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 10px;
        }
        
        .price-input-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .price-input-label {
            font-size: 1.2rem;
            color: #6c757d;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .price-input {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.4rem;
            text-align: center;
            transition: border-color 0.3s;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .price-input:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .price-separator {
            color: #6c757d;
            font-size: 1.6rem;
            font-weight: bold;
            padding: 0 5px;
        }
        
        .apply-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.4rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }
        
        .apply-btn:hover {
            background: linear-gradient(to right, #2980b9, #2573a7);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }
        
        /* Sort Section Styles */
        .sort-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            border: 1px solid #e9ecef;
        }
        
        .sort-select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.4rem;
            color: #2c3e50;
            background: white;
            cursor: pointer;
            transition: border-color 0.3s;
            font-weight: 500;
        }
        
        .sort-select:focus {
            border-color: #3498db;
            outline: none;
        }
        
        /* Featured Products */
        .featured-section {
            margin-bottom: 3rem;
        }
        
        .featured-title {
            font-size: 2.4rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .featured-title i {
            color: #f39c12;
        }
        
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .featured-card {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            border-radius: 15px;
            padding: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .featured-card:nth-child(2) {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        
        .featured-card h3 {
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .featured-card p {
            font-size: 1.4rem;
            opacity: 0.9;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .featured-btn {
            display: inline-block;
            background: white;
            color: #3498db;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.4rem;
            transition: all 0.3s ease;
            align-self: flex-start;
        }
        
        .featured-card:nth-child(2) .featured-btn {
            color: #e74c3c;
        }
        
        .featured-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Products Grid */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .products-title {
            font-size: 2.4rem;
            color: #2c3e50;
            font-weight: 700;
        }
        
        .products-count {
            font-size: 1.4rem;
            color: #7f8c8d;
            background: #ecf0f1;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        /* Products Grid Styles */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2.5rem;
        }

        .products-grid form {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #e8e8e8;
        }

        .products-grid form:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .products-grid form img {
            width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 1.5rem;
            transition: transform 0.5s ease;
        }

        .products-grid form:hover img {
            transform: scale(1.05);
        }

        .products-grid form .fas.fa-heart {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            font-size: 2rem;
            color: #ff4757;
            cursor: pointer;
            background: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border: 1px solid #eee;
            z-index: 10;
        }

        .products-grid form .fas.fa-heart:hover {
            background: #ff4757;
            color: white;
        }

        .products-grid form .fas.fa-eye {
            position: absolute;
            top: 5rem;
            right: 1.5rem;
            font-size: 2rem;
            color: #3498db;
            cursor: pointer;
            background: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border: 1px solid #eee;
            z-index: 10;
            text-decoration: none;
        }

        .products-grid form .fas.fa-eye:hover {
            background: #3498db;
            color: white;
        }

        .products-grid form .name {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 1rem;
            font-weight: 600;
            line-height: 1.4;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .products-grid form .flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 1.5rem 0;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .products-grid form .price {
            font-size: 2.2rem;
            color: #e74c3c;
            font-weight: 700;
        }

        .products-grid form .qty {
            width: 70px;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.6rem;
            text-align: center;
            font-weight: 600;
            color: #2c3e50;
            transition: border-color 0.3s;
        }

        .products-grid form .qty:focus {
            border-color: #3498db;
            outline: none;
        }

        .products-grid form .btn {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.6rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .products-grid form .btn:hover {
            background: linear-gradient(to right, #27ae60, #219653);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }
        
        /* Product Badges */
        .product-badge {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-size: 1.2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 1;
        }

        .badge-new {
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
        }

        .badge-hot {
            background: linear-gradient(to right, #e74c3c, #c0392b);
            color: white;
        }

        /* Empty State */
        .shop-empty {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            grid-column: 1 / -1;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .shop-container {
                grid-template-columns: 250px 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .shop-container {
                grid-template-columns: 1fr;
            }
            
            .shop-sidebar {
                position: static;
                margin-bottom: 2rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .featured-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .shop-container {
                padding: 1rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1.5rem;
            }
            
            .featured-card {
                padding: 1.5rem;
                min-height: 180px;
            }
            
            .price-inputs-container {
                flex-direction: column;
                gap: 8px;
            }
            
            .price-separator {
                display: none;
            }
        }
   </style>

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<div class="shop-container">
    
    <!-- Sidebar -->
    <aside class="shop-sidebar">
        <h2 class="sidebar-title">
            <i class="fas fa-th-large"></i>
            Categories
        </h2>
        
        <ul class="categories-list">
            <li><a href="shop.php?category=all" class="<?= $current_category == 'all' ? 'active' : '' ?>">
                <i class="fas fa-box"></i> All Products
                <span class="category-count"><?= $category_counts['all'] ?></span>
            </a></li>
            <li><a href="shop.php?category=mobile" class="<?= $current_category == 'mobile' ? 'active' : '' ?>">
                <i class="fas fa-mobile-alt"></i> Mobile Phones
                <span class="category-count"><?= $category_counts['mobile'] ?></span>
            </a></li>
            <li><a href="shop.php?category=laptop" class="<?= $current_category == 'laptop' ? 'active' : '' ?>">
                <i class="fas fa-laptop"></i> Laptops
                <span class="category-count"><?= $category_counts['laptop'] ?></span>
            </a></li>
            <li><a href="shop.php?category=accessories" class="<?= $current_category == 'accessories' ? 'active' : '' ?>">
                <i class="fas fa-headphones"></i> Accessories
                <span class="category-count"><?= $category_counts['accessories'] ?></span>
            </a></li>
            <li><a href="shop.php?category=audio" class="<?= $current_category == 'audio' ? 'active' : '' ?>">
                <i class="fas fa-volume-up"></i> Audio
                <span class="category-count"><?= $category_counts['audio'] ?></span>
            </a></li>
            <li><a href="shop.php?category=gaming" class="<?= $current_category == 'gaming' ? 'active' : '' ?>">
                <i class="fas fa-gamepad"></i> Gaming
                <span class="category-count"><?= $category_counts['gaming'] ?></span>
            </a></li>
        </ul>
        
        <!-- Price Range Section - FIXED -->
        <div class="filter-section">
            <h3 class="filter-title">
                Price Range
                <i class="fas fa-rupee-sign" style="font-size: 1.4rem;"></i>
            </h3>
            
            <div class="price-range-container">
                <div class="price-labels">
                    <span>Rs.0</span>
                    <span>Rs.<?= number_format($max_price) ?></span>
                </div>
                
                <input type="range" class="price-range-slider" id="price-slider" 
                       min="0" max="<?= $max_price ?>" value="<?= $max_price ?>"
                       oninput="updatePriceInputs()">
                
                <div class="price-inputs-container">
                    <div class="price-input-group">
                        <div class="price-input-label">Min</div>
                        <input type="number" class="price-input" id="min-price" 
                               value="0" min="0" max="<?= $max_price ?>"
                               onchange="updatePriceSlider()">
                    </div>
                    
                    <div class="price-separator">-</div>
                    
                    <div class="price-input-group">
                        <div class="price-input-label">Max</div>
                        <input type="number" class="price-input" id="max-price" 
                               value="<?= $max_price ?>" min="0" max="<?= $max_price ?>"
                               onchange="updatePriceSlider()">
                    </div>
                </div>
            </div>
            
            <button class="apply-btn" onclick="filterByPrice()">
                <i class="fas fa-filter"></i> Apply Filter
            </button>
        </div>
        
        <!-- Sort Section -->
        <div class="sort-section">
            <h3 class="filter-title">
                Sort By
                <i class="fas fa-sort-amount-down"></i>
            </h3>
            <select class="sort-select" id="sort-select">
                <option value="default">Default (Newest)</option>
                <option value="price_low">Price: Low to High</option>
                <option value="price_high">Price: High to Low</option>
                <option value="name_asc">Name: A to Z</option>
                <option value="name_desc">Name: Z to A</option>
            </select>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="shop-main">
        <!-- Featured Products -->
        <section class="featured-section">
            <h2 class="featured-title">
                <i class="fas fa-star"></i>
                Featured Products
            </h2>
            
            <div class="featured-grid">
                <div class="featured-card">
                    <h3>Premium Collection</h3>
                    <p>Discover our handpicked selection of premium electronics and gadgets for the ultimate experience.</p>
                    <a href="shop.php?category=all" class="featured-btn">Explore All</a>
                </div>
                
                <div class="featured-card">
                    <h3>New Arrivals</h3>
                    <p>Check out the latest products added to our collection. Stay ahead with cutting-edge technology.</p>
                    <a href="shop.php" class="featured-btn">View New</a>
                </div>
            </div>
        </section>
        
        <!-- Products Header -->
        <div class="products-header">
            <h2 class="products-title">
                <?php 
                $category_names = [
                    'all' => 'All Products',
                    'mobile' => 'Mobile Phones',
                    'laptop' => 'Laptops',
                    'accessories' => 'Accessories',
                    'audio' => 'Audio',
                    'gaming' => 'Gaming'
                ];
                echo $category_names[$current_category] ?? 'Products';
                ?>
            </h2>
            <div class="products-count">
                <?= count($display_products) ?> products
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="products-grid" id="products-grid">
            <?php
            if(count($display_products) > 0){
                $count = 0;
                foreach($display_products as $fetch_product){
                    $count++;
                    $badge_class = ($count <= 3) ? 'badge-new' : (($count % 5 == 0) ? 'badge-hot' : '');
                    $badge_text = ($count <= 3) ? 'New' : (($count % 5 == 0) ? 'Hot' : '');
            ?>
            <form action="" method="post" class="product-card" data-price="<?= $fetch_product['price'] ?>" data-name="<?= htmlspecialchars($fetch_product['name']) ?>">
                <?php if($badge_class): ?>
                <div class="product-badge <?= $badge_class; ?>"><?= $badge_text; ?></div>
                <?php endif; ?>
                
                <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
                <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
                <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
                <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
                
                <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>
                <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
                
                <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="<?= $fetch_product['name']; ?>">
                
                <div class="name"><?= $fetch_product['name']; ?></div>
                
                <div class="flex">
                    <div class="price">Rs. <?= number_format($fetch_product['price']); ?>/-</div>
                    <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
                </div>
                
                <input type="submit" value="Add to Cart" class="btn" name="add_to_cart">
            </form>
            <?php
                }
            } else {
            ?>
            <div class="shop-empty">
                <i class="fas fa-box-open"></i>
                <h3>No Products Found</h3>
                <p>No products available in this category. Please check back soon!</p>
                <a href="shop.php?category=all" class="featured-btn" style="margin-top: 20px;">View All Products</a>
            </div>
            <?php
            }
            ?>
        </div>
    </main>
</div>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

<script>
    // Update price inputs when slider changes
    function updatePriceInputs() {
        const slider = document.getElementById('price-slider');
        const maxPrice = document.getElementById('max-price');
        maxPrice.value = slider.value;
    }
    
    // Update slider when price inputs change
    function updatePriceSlider() {
        const minInput = document.getElementById('min-price');
        const maxInput = document.getElementById('max-price');
        const slider = document.getElementById('price-slider');
        
        // Validate inputs
        const minPrice = parseInt(minInput.value) || 0;
        const maxPrice = parseInt(maxInput.value) || <?= $max_price ?>;
        
        // Ensure min <= max
        if (minPrice > maxPrice) {
            minInput.value = 0;
            maxInput.value = maxPrice;
        }
        
        // Update slider
        slider.value = maxPrice;
    }
    
    // Filter by price (client-side)
    function filterByPrice() {
        const minPrice = parseInt(document.getElementById('min-price').value) || 0;
        const maxPrice = parseInt(document.getElementById('max-price').value) || <?= $max_price ?>;
        const productCards = document.querySelectorAll('.products-grid form');
        let visibleCount = 0;
        
        if (minPrice > maxPrice) {
            alert('Minimum price cannot be greater than maximum price');
            return;
        }
        
        productCards.forEach(card => {
            const price = parseInt(card.getAttribute('data-price')) || 0;
            
            if (price >= minPrice && price <= maxPrice) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Update product count
        document.querySelector('.products-count').textContent = visibleCount + ' products';
        
        // Show message if no products
        const productsGrid = document.getElementById('products-grid');
        let emptyMessage = productsGrid.querySelector('.empty-message');
        
        if (visibleCount === 0) {
            if (!emptyMessage) {
                emptyMessage = document.createElement('div');
                emptyMessage.className = 'shop-empty';
                emptyMessage.innerHTML = `
                    <i class="fas fa-search"></i>
                    <h3>No Products Match Your Filter</h3>
                    <p>Try adjusting your price range.</p>
                    <button onclick="resetFilters()" class="featured-btn" style="margin-top: 20px;">Reset Filters</button>
                `;
                productsGrid.appendChild(emptyMessage);
            }
        } else if (emptyMessage) {
            emptyMessage.remove();
        }
    }
    
    // Reset filters
    function resetFilters() {
        document.getElementById('min-price').value = 0;
        document.getElementById('max-price').value = <?= $max_price ?>;
        document.getElementById('price-slider').value = <?= $max_price ?>;
        filterByPrice();
    }
    
    // Sort products (client-side)
    document.getElementById('sort-select').addEventListener('change', function() {
        const sortBy = this.value;
        const productsGrid = document.getElementById('products-grid');
        const productCards = Array.from(productsGrid.querySelectorAll('form:not([style*="display: none"])'));
        
        productCards.sort((a, b) => {
            const priceA = parseInt(a.getAttribute('data-price')) || 0;
            const priceB = parseInt(b.getAttribute('data-price')) || 0;
            const nameA = a.getAttribute('data-name').toLowerCase();
            const nameB = b.getAttribute('data-name').toLowerCase();
            
            switch(sortBy) {
                case 'price_low':
                    return priceA - priceB;
                case 'price_high':
                    return priceB - priceA;
                case 'name_asc':
                    return nameA.localeCompare(nameB);
                case 'name_desc':
                    return nameB.localeCompare(nameA);
                default:
                    return 0;
            }
        });
        
        // Reorder in DOM
        productCards.forEach(card => {
            productsGrid.appendChild(card);
        });
    });
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Update price labels with formatted numbers
        const maxPrice = <?= $max_price ?>;
        document.querySelector('.price-labels span:last-child').textContent = 'Rs.' + maxPrice.toLocaleString();
        
        // Update category active states
        const currentCategory = '<?= $current_category ?>';
        document.querySelectorAll('.categories-list a').forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').includes(`category=${currentCategory}`)) {
                link.classList.add('active');
            }
        });
    });
</script>

</body>
</html>