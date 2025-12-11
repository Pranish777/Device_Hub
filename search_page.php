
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
   <title>Search - DeviceHub</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Simple Search Page Styles */
      .search-form {
         background: #fff;
         padding: 20px 0;
         margin-bottom: 30px;
         border-bottom: 1px solid #eee;
      }
      
      .search-form form {
         max-width: 600px;
         margin: 0 auto;
         display: flex;
         gap: 0;
      }
      
      .search-form input {
         flex: 1;
         padding: 12px 15px;
         border: 1px solid #ddd;
         border-right: none;
         border-radius: 4px 0 0 4px;
         font-size: 16px;
      }
      
      .search-form button {
         background: #2563eb;
         color: white;
         border: none;
         padding: 0 25px;
         border-radius: 0 4px 4px 0;
         cursor: pointer;
         font-size: 16px;
      }
      
      .search-form button:hover {
         background: #1d4ed8;
      }
      
      .products {
         padding: 0 20px 40px;
      }
      
      .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
         gap: 25px;
         max-width: 1200px;
         margin: 0 auto;
      }
      
      .products .box {
         background: white;
         border: 1px solid #e5e7eb;
         border-radius: 8px;
         padding: 20px;
         transition: transform 0.2s ease;
         position: relative;
      }
      
      .products .box:hover {
         transform: translateY(-5px);
         border-color: #2563eb;
         box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      }
      
      .products .box img {
         width: 100%;
         height: 180px;
         object-fit: contain;
         margin-bottom: 15px;
      }
      
      .products .box .name {
         font-size: 16px;
         color: #1f2937;
         margin-bottom: 10px;
         font-weight: 500;
         line-height: 1.4;
      }
      
      .products .box .flex {
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin: 15px 0;
         padding-top: 15px;
         border-top: 1px solid #f3f4f6;
      }
      
      .products .box .price {
         font-size: 20px;
         color: #059669;
         font-weight: 600;
      }
      
      .products .box .qty {
         width: 70px;
         padding: 8px;
         border: 1px solid #d1d5db;
         border-radius: 4px;
         text-align: center;
      }
      
      .products .box .btn {
         width: 100%;
         padding: 12px;
         background: #2563eb;
         color: white;
         border: none;
         border-radius: 4px;
         font-size: 15px;
         font-weight: 500;
         cursor: pointer;
         transition: background 0.2s;
      }
      
      .products .box .btn:hover {
         background: #1d4ed8;
      }
      
      .products .box .fas.fa-heart {
         position: absolute;
         top: 15px;
         right: 15px;
         color: #9ca3af;
         background: white;
         padding: 8px;
         border-radius: 50%;
         box-shadow: 0 2px 5px rgba(0,0,0,0.1);
         cursor: pointer;
         z-index: 2;
         border: none;
      }
      
      .products .box .fas.fa-heart:hover {
         color: #ef4444;
      }
      
      .products .box .fas.fa-eye {
         position: absolute;
         top: 55px;
         right: 15px;
         color: #9ca3af;
         background: white;
         padding: 8px;
         border-radius: 50%;
         box-shadow: 0 2px 5px rgba(0,0,0,0.1);
         cursor: pointer;
         z-index: 2;
      }
      
      .products .box .fas.fa-eye:hover {
         color: #2563eb;
      }
      
      .empty {
         text-align: center;
         padding: 50px;
         color: #6b7280;
         font-size: 18px;
         background: #f9fafb;
         border-radius: 8px;
         margin: 40px auto;
         max-width: 600px;
      }
      
      @media (max-width: 768px) {
         .box-container {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
         }
         
         .products {
            padding: 0 15px 30px;
         }
      }
      
      @media (max-width: 480px) {
         .box-container {
            grid-template-columns: 1fr;
         }
         
         .search-form form {
            margin: 0 15px;
         }
      }
   </style>

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="search-form">
   <form action="" method="post">
      <input type="text" name="search_box" placeholder="Search products..." maxlength="100" class="box" required>
      <button type="submit" class="fas fa-search" name="search_btn"> Search</button>
   </form>
</section>

<section class="products" style="padding-top: 0;">

   <div class="box-container">

   <?php
     if(isset($_POST['search_box']) OR isset($_POST['search_btn'])){
     $search_box = $_POST['search_box'];
     $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE '%{$search_box}%'"); 
     $select_products->execute();
     if($select_products->rowCount() > 0){
      while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="" method="post" class="box">
      <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
      <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
      <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">
      <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>
      <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="<?= $fetch_product['name']; ?>">
      <div class="name"><?= $fetch_product['name']; ?></div>
      <div class="flex">
         <div class="price"><span>₹</span><?= $fetch_product['price']; ?></div>
         <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
      </div>
      <input type="submit" value="Add to Cart" class="btn" name="add_to_cart">
   </form>
   <?php
         }
      }else{
         echo '<p class="empty">No products found for your search.</p>';
      }
   }
   ?>

   </div>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>