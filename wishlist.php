<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:user_login.php');
};

include 'components/wishlist_cart.php';

if(isset($_POST['delete'])){
   $wishlist_id = $_POST['wishlist_id'];
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE id = ?");
   $delete_wishlist_item->execute([$wishlist_id]);
}

if(isset($_GET['delete_all'])){
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE user_id = ?");
   $delete_wishlist_item->execute([$user_id]);
   header('location:wishlist.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Wishlist - Save Your Favorite Products</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <!-- wishlist page specific styles -->
   <style>
        .wishlist-section {
            padding: 4rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
            min-height: 70vh;
        }

        .wishlist-section .heading {
            font-size: 3.5rem;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 1rem;
            position: relative;
            padding-bottom: 1rem;
            font-weight: 700;
        }

        .wishlist-section .heading:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, #e74c3c, #c0392b);
            border-radius: 2px;
        }

        .section-description {
            text-align: center;
            font-size: 1.6rem;
            color: #7f8c8d;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
        }

        .wishlist-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #e8e8e8;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .wishlist-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .wishlist-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, #e74c3c, #c0392b);
        }

        .wishlist-heart {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            font-size: 2rem;
            color: #e74c3c;
            background: rgba(255, 255, 255, 0.9);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            z-index: 2;
            animation: heartbeat 1.5s infinite;
        }

        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .product-image-container {
            position: relative;
            height: 220px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow: hidden;
        }

        .wishlist-card img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        .wishlist-card:hover img {
            transform: scale(1.05);
        }

        .quick-view-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.8);
            background: rgba(52, 152, 219, 0.9);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            text-decoration: none;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .product-image-container:hover .quick-view-btn {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        .product-image-container:hover::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.1);
        }

        .wishlist-details {
            padding: 2rem;
        }

        .product-name {
            font-size: 1.8rem;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1.5rem;
            line-height: 1.4;
            height: 50px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price-quantity {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .product-price {
            font-size: 2.2rem;
            color: #e74c3c;
            font-weight: 700;
            display: flex;
            align-items: baseline;
            gap: 0.3rem;
        }

        .currency-symbol {
            font-size: 1.6rem;
            color: #7f8c8d;
        }

        .price-amount {
            font-size: 2.2rem;
        }

        .price-suffix {
            font-size: 1.4rem;
            color: #7f8c8d;
        }

        .quantity-input {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .quantity-input label {
            font-size: 1.4rem;
            color: #7f8c8d;
            font-weight: 500;
        }

        .quantity-input input.qty {
            width: 70px;
            padding: 0.8rem 1rem;
            font-size: 1.6rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            color: #2c3e50;
            transition: border-color 0.3s;
        }

        .quantity-input input.qty:focus {
            border-color: #3498db;
            outline: none;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .add-to-cart-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .add-to-cart-btn:hover {
            background: linear-gradient(to right, #27ae60, #219653);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        .delete-wishlist-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(to right, #e74c3c, #c0392b);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .delete-wishlist-btn:hover {
            background: linear-gradient(to right, #c0392b, #a93226);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        /* Wishlist Summary */
        .wishlist-summary {
            background: white;
            border-radius: 15px;
            padding: 3rem;
            margin-top: 3rem;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            text-align: center;
            border: 1px solid #e8e8e8;
        }

        .wishlist-summary p {
            font-size: 2.8rem;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .wishlist-summary p span {
            color: #e74c3c;
            font-size: 3.2rem;
        }

        .summary-actions {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .summary-actions a {
            padding: 1.2rem 2.5rem;
            font-size: 1.6rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .option-btn {
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
        }

        .option-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .summary-delete-btn {
            background: linear-gradient(to right, #e74c3c, #c0392b);
            color: white;
        }

        .summary-delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Empty Wishlist */
        .wishlist-empty {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            grid-column: 1 / -1;
        }

        .wishlist-empty i {
            font-size: 8rem;
            color: #e74c3c;
            margin-bottom: 2rem;
            opacity: 0.7;
            animation: heartbeat 2s infinite;
        }

        .wishlist-empty h3 {
            font-size: 2.8rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .wishlist-empty p {
            font-size: 1.6rem;
            color: #7f8c8d;
            margin-bottom: 2rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        .wishlist-empty a {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1.2rem 3rem;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 1.6rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .wishlist-empty a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .wishlist-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .wishlist-section {
                padding: 2rem 1rem;
            }
            
            .wishlist-section .heading {
                font-size: 2.8rem;
            }
            
            .wishlist-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                gap: 2rem;
            }
            
            .wishlist-summary {
                padding: 2rem;
            }
            
            .wishlist-summary p {
                font-size: 2.4rem;
            }
            
            .wishlist-summary p span {
                font-size: 2.8rem;
            }
            
            .summary-actions {
                flex-direction: column;
                gap: 1rem;
            }
            
            .summary-actions a {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .wishlist-grid {
                grid-template-columns: 1fr;
            }
            
            .wishlist-details {
                padding: 1.5rem;
            }
            
            .product-price-quantity {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .quantity-input {
                justify-content: center;
            }
            
            .wishlist-section .heading {
                font-size: 2.4rem;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .wishlist-card {
            animation: fadeInUp 0.5s ease-out;
        }

        /* Wishlist item counter */
        .wishlist-count {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: #3498db;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
   </style>

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="wishlist-section">

   <h1 class="heading">My Wishlist</h1>
   <p class="section-description">Save your favorite products here and add them to cart when you're ready to purchase.</p>

   <div class="wishlist-grid">

   <?php
      $grand_total = 0;
      $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ? ORDER BY id DESC");
      $select_wishlist->execute([$user_id]);
      
      if($select_wishlist->rowCount() > 0){
         $item_count = 0;
         while($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)){
            $grand_total += $fetch_wishlist['price'];
            $item_count++;
   ?>
   <form action="" method="post" class="wishlist-card">
      <div class="wishlist-count"><?= $item_count; ?></div>
      <div class="wishlist-heart">
         <i class="fas fa-heart"></i>
      </div>
      
      <input type="hidden" name="pid" value="<?= $fetch_wishlist['pid']; ?>">
      <input type="hidden" name="wishlist_id" value="<?= $fetch_wishlist['id']; ?>">
      <input type="hidden" name="name" value="<?= $fetch_wishlist['name']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_wishlist['price']; ?>">
      <input type="hidden" name="image" value="<?= $fetch_wishlist['image']; ?>">
      
      <div class="product-image-container">
         <img src="uploaded_img/<?= $fetch_wishlist['image']; ?>" alt="<?= $fetch_wishlist['name']; ?>">
         <a href="quick_view.php?pid=<?= $fetch_wishlist['pid']; ?>" class="quick-view-btn" title="Quick View">
            <i class="fas fa-eye"></i>
         </a>
      </div>
      
      <div class="wishlist-details">
         <div class="product-name"><?= $fetch_wishlist['name']; ?></div>
         
         <div class="product-price-quantity">
            <div class="product-price">
               <span class="currency-symbol">Rs.</span>
               <span class="price-amount"><?= number_format($fetch_wishlist['price']); ?></span>
               <span class="price-suffix">/-</span>
            </div>
            
            <div class="quantity-input">
               <label for="qty_<?= $fetch_wishlist['id']; ?>">Qty:</label>
               <input type="number" name="qty" class="qty" id="qty_<?= $fetch_wishlist['id']; ?>" 
                      min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
            </div>
         </div>
         
         <div class="action-buttons">
            <input type="submit" value="Add to Cart" class="add-to-cart-btn" name="add_to_cart">
            <input type="submit" value="Remove Item" onclick="return confirm('Remove this from wishlist?');" class="delete-wishlist-btn" name="delete">
         </div>
      </div>
   </form>
   <?php
         }
      }else{
   ?>
   <div class="wishlist-empty">
      <i class="fas fa-heart"></i>
      <h3>Your Wishlist is Empty</h3>
      <p>You haven't added any products to your wishlist yet. Start exploring our products!</p>
      <a href="shop.php"><i class="fas fa-shopping-bag"></i> Browse Products</a>
   </div>
   <?php
      }
   ?>
   </div>

   <?php if($grand_total > 0): ?>
   <div class="wishlist-summary">
      <p>Total Items: <span><?= $item_count; ?></span> | Total Value: <span>Rs.<?= number_format($grand_total); ?>/-</span></p>
      <div class="summary-actions">
         <a href="shop.php" class="option-btn"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
         <a href="wishlist.php?delete_all" class="summary-delete-btn" onclick="return confirm('Remove all items from wishlist?');">
            <i class="fas fa-trash-alt"></i> Clear Wishlist
         </a>
      </div>
   </div>
   <?php endif; ?>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

<script>
   // Quantity validation
   document.querySelectorAll('.qty').forEach(input => {
       input.addEventListener('change', function() {
           if (this.value < 1) this.value = 1;
           if (this.value > 99) this.value = 99;
       });
       
       input.addEventListener('keypress', function(e) {
           if (this.value.length >= 2 && e.key !== 'Backspace' && e.key !== 'Delete') {
               e.preventDefault();
           }
       });
   });

   // Add to cart animation
   document.querySelectorAll('.add-to-cart-btn').forEach(button => {
       button.addEventListener('click', function(e) {
           e.preventDefault();
           
           const originalText = this.value;
           const originalHTML = this.innerHTML;
           
           this.disabled = true;
           this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
           
           setTimeout(() => {
               this.innerHTML = '<i class="fas fa-check"></i> Added!';
               this.style.background = 'linear-gradient(to right, #27ae60, #219653)';
               
               setTimeout(() => {
                   this.innerHTML = originalHTML;
                   this.value = originalText;
                   this.style.background = 'linear-gradient(to right, #2ecc71, #27ae60)';
                   this.disabled = false;
                   
                   // Submit the form after animation
                   this.closest('form').submit();
               }, 1000);
           }, 800);
       });
   });

   // Remove from wishlist animation
   document.querySelectorAll('.delete-wishlist-btn').forEach(button => {
       button.addEventListener('click', function(e) {
           if (!confirm('Are you sure you want to remove this item from your wishlist?')) {
               e.preventDefault();
               return false;
           }
           
           const card = this.closest('.wishlist-card');
           card.style.transform = 'translateY(-8px) scale(0.95)';
           card.style.opacity = '0.5';
           
           setTimeout(() => {
               card.style.transition = 'all 0.5s ease';
               card.style.transform = 'translateY(100px) scale(0.8)';
               card.style.opacity = '0';
               
               setTimeout(() => {
                   card.closest('form').submit();
               }, 500);
           }, 300);
           
           e.preventDefault();
       });
   });

   // Quick view button enhancement
   document.querySelectorAll('.quick-view-btn').forEach(btn => {
       btn.addEventListener('click', function(e) {
           this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
       });
   });
</script>

</body>
</html>