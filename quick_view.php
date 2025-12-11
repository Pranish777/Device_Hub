<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/wishlist_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Quick View - <?= isset($fetch_product['name']) ? $fetch_product['name'] : 'Product Details'; ?></title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <!-- quick view page specific styles -->
   <style>
        .quick-view-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            min-height: 70vh;
        }

        .quick-view-section .heading {
            font-size: 3rem;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            padding-bottom: 1rem;
            font-weight: 700;
        }

        .quick-view-section .heading:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            border-radius: 2px;
        }

        .quick-view-section .box {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid #e8e8e8;
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-display-row {
            display: flex;
            flex-wrap: wrap;
            min-height: 500px;
        }

        .image-container {
            flex: 1;
            min-width: 300px;
            padding: 3rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .main-image {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e8e8e8;
            overflow: hidden;
        }

        .main-image img {
            max-width: 100%;
            max-height: 350px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .main-image img:hover {
            transform: scale(1.05);
        }

        .sub-image {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .sub-image img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            padding: 0.5rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .sub-image img:hover,
        .sub-image img.active {
            border-color: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
        }

        .product-content {
            flex: 1;
            min-width: 300px;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .product-name {
            font-size: 2.8rem;
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.3;
        }

        .product-price-section {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #f1f1f1;
        }

        .product-price {
            font-size: 3.2rem;
            color: #e74c3c;
            font-weight: 700;
            display: flex;
            align-items: baseline;
            gap: 0.3rem;
        }

        .currency-symbol {
            font-size: 2rem;
            color: #7f8c8d;
        }

        .price-amount {
            font-size: 3.2rem;
        }

        .price-suffix {
            font-size: 1.8rem;
            color: #7f8c8d;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            width: fit-content;
        }

        .quantity-selector label {
            font-size: 1.6rem;
            color: #2c3e50;
            font-weight: 600;
        }

        .quantity-selector input.qty {
            width: 80px;
            padding: 0.8rem 1rem;
            font-size: 1.8rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            color: #2c3e50;
            background: white;
            transition: border-color 0.3s;
        }

        .quantity-selector input.qty:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .product-details {
            margin: 2rem 0;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 4px solid #3498db;
        }

        .details-label {
            font-size: 1.6rem;
            color: #3498db;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .details-content {
            font-size: 1.5rem;
            color: #2c3e50;
            line-height: 1.8;
            text-align: justify;
        }

        .product-actions {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .product-actions .btn {
            flex: 1;
            min-width: 200px;
            padding: 1.4rem 2rem;
            font-size: 1.6rem;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-actions .btn[name="add_to_cart"] {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }

        .product-actions .btn[name="add_to_cart"]:hover {
            background: linear-gradient(135deg, #27ae60, #219653);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.3);
        }

        .product-actions .option-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .product-actions .option-btn:hover {
            background: linear-gradient(135deg, #2980b9, #1f618d);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
        }

        /* Empty State */
        .quick-view-empty {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid #e8e8e8;
        }

        .quick-view-empty i {
            font-size: 6rem;
            color: #bdc3c7;
            margin-bottom: 2rem;
            opacity: 0.7;
        }

        .quick-view-empty h3 {
            font-size: 2.4rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .quick-view-empty p {
            font-size: 1.6rem;
            color: #7f8c8d;
            margin-bottom: 2rem;
        }

        .quick-view-empty a {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 1.6rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .quick-view-empty a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .product-display-row {
                flex-direction: column;
            }
            
            .image-container {
                padding: 2rem;
            }
            
            .product-content {
                padding: 2rem;
            }
        }

        @media (max-width: 768px) {
            .quick-view-section {
                padding: 2rem 1rem;
            }
            
            .quick-view-section .heading {
                font-size: 2.4rem;
            }
            
            .product-name {
                font-size: 2.2rem;
            }
            
            .product-price {
                font-size: 2.8rem;
            }
            
            .price-amount {
                font-size: 2.8rem;
            }
            
            .product-actions {
                flex-direction: column;
            }
            
            .product-actions .btn {
                width: 100%;
                min-width: auto;
            }
        }

        @media (max-width: 450px) {
            .product-price-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }
            
            .sub-image {
                gap: 1rem;
            }
            
            .sub-image img {
                width: 70px;
                height: 70px;
            }
            
            .quantity-selector {
                width: 100%;
                justify-content: space-between;
            }
        }

        /* Back to Shop */
        .back-to-shop {
            text-align: center;
            margin-top: 3rem;
        }

        .back-to-shop a {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-to-shop a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(155, 89, 182, 0.3);
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
   </style>

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="quick-view-section">

   <h1 class="heading">Product Details</h1>

   <?php
     $pid = $_GET['pid'];
     $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?"); 
     $select_products->execute([$pid]);
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="" method="post" class="box">
      <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
      <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
      <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
      
      <div class="product-display-row">
         <div class="image-container">
            <div class="main-image">
               <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="<?= $fetch_product['name']; ?>" id="mainImage">
            </div>
            <div class="sub-image">
               <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="Image 1" class="active" onclick="changeImage(this)">
               <img src="uploaded_img/<?= $fetch_product['image_02']; ?>" alt="Image 2" onclick="changeImage(this)">
               <img src="uploaded_img/<?= $fetch_product['image_03']; ?>" alt="Image 3" onclick="changeImage(this)">
            </div>
         </div>
         
         <div class="product-content">
            <h1 class="product-name"><?= $fetch_product['name']; ?></h1>
            
            <div class="product-price-section">
               <div class="product-price">
                  <span class="currency-symbol">Rs.</span>
                  <span class="price-amount"><?= number_format($fetch_product['price']); ?></span>
                  <span class="price-suffix">/-</span>
               </div>
               
               <div class="quantity-selector">
                  <label for="quantity">Quantity:</label>
                  <input type="number" name="qty" class="qty" id="quantity" 
                         min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
               </div>
            </div>
            
            <div class="product-details">
               <div class="details-label">
                  <i class="fas fa-info-circle"></i>
                  Product Description
               </div>
               <div class="details-content">
                  <?= nl2br($fetch_product['details']); ?>
               </div>
            </div>
            
            <div class="product-actions">
               <input type="submit" value="Add to Cart" class="btn" name="add_to_cart">
               <input type="submit" class="option-btn" name="add_to_wishlist" value="Add to Wishlist">
            </div>
         </div>
      </div>
   </form>
   
   <div class="back-to-shop">
      <a href="shop.php"><i class="fas fa-arrow-left"></i> Back to Shop</a>
   </div>
   <?php
      }
   }else{
   ?>
   <div class="quick-view-empty">
      <i class="fas fa-exclamation-triangle"></i>
      <h3>Product Not Found</h3>
      <p>The product you're looking for is no longer available or doesn't exist.</p>
      <a href="shop.php"><i class="fas fa-shopping-cart"></i> Continue Shopping</a>
   </div>
   <?php
   }
   ?>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

<script>
   // Image switching functionality
   function changeImage(element) {
       const mainImage = document.getElementById('mainImage');
       mainImage.src = element.src;
       mainImage.alt = element.alt;
       
       // Update active class
       document.querySelectorAll('.sub-image img').forEach(img => {
           img.classList.remove('active');
       });
       element.classList.add('active');
   }

   // Quantity validation
   const quantityInput = document.querySelector('.qty');
   if (quantityInput) {
       quantityInput.addEventListener('change', function() {
           if (this.value < 1) this.value = 1;
           if (this.value > 99) this.value = 99;
       });
       
       quantityInput.addEventListener('keypress', function(e) {
           if (this.value.length >= 2 && e.key !== 'Backspace' && e.key !== 'Delete') {
               e.preventDefault();
           }
       });
   }

   // Add loading animation to buttons
   document.querySelectorAll('.product-actions input[type="submit"]').forEach(button => {
       button.addEventListener('click', function() {
           const originalText = this.value;
           const isAddToCart = this.name === 'add_to_cart';
           const isWishlist = this.name === 'add_to_wishlist';
           
           this.disabled = true;
           
           if (isAddToCart) {
               this.value = 'Adding to Cart...';
           } else if (isWishlist) {
               this.value = 'Adding to Wishlist...';
           }
           
           setTimeout(() => {
               if (isAddToCart) {
                   this.value = '✓ Added to Cart!';
               } else if (isWishlist) {
                   this.value = '✓ Added to Wishlist!';
               }
               
               setTimeout(() => {
                   this.value = originalText;
                   this.disabled = false;
               }, 1500);
           }, 800);
       });
   });
</script>

</body>
</html>