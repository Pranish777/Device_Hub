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
   <title>category</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Simple Design Improvements */
      .products {
         padding: 30px 0;
         background: #f5f5f5;
      }
      
      .heading {
         text-align: center;
         font-size: 28px;
         color: #333;
         margin-bottom: 30px;
         padding-top: 20px;
      }
      
      .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
         gap: 25px;
         max-width: 1200px;
         margin: 0 auto;
         padding: 0 20px;
      }
      
      .products .box {
         background: white;
         border-radius: 10px;
         padding: 20px;
         text-align: center;
         transition: all 0.3s ease;
         box-shadow: 0 3px 10px rgba(0,0,0,0.08);
         border: 1px solid #eee;
         position: relative;
      }
      
      .products .box:hover {
         transform: translateY(-5px);
         box-shadow: 0 8px 20px rgba(0,0,0,0.12);
      }
      
      .products .box img {
         width: 100%;
         height: 180px;
         object-fit: contain;
         margin-bottom: 15px;
      }
      
      .products .box .name {
         font-size: 16px;
         color: #333;
         margin-bottom: 10px;
         font-weight: 500;
         line-height: 1.4;
      }
      
      .products .box .flex {
         display: flex;
         align-items: center;
         justify-content: space-between;
         margin: 15px 0;
         padding: 10px 0;
         border-top: 1px solid #f0f0f0;
      }
      
      .products .box .price {
         font-size: 20px;
         color: #28a745;
         font-weight: 600;
      }
      
      .products .box .price span {
         font-size: 14px;
         color: #666;
      }
      
      .products .box .qty {
         width: 70px;
         padding: 8px;
         border: 1px solid #ddd;
         border-radius: 5px;
         font-size: 16px;
         text-align: center;
      }
      
      .products .box .qty:focus {
         border-color: #007bff;
         outline: none;
      }
      
      .products .box .btn {
         width: 100%;
         padding: 12px;
         background: #007bff;
         color: white;
         border: none;
         border-radius: 5px;
         font-size: 16px;
         cursor: pointer;
         transition: background 0.3s;
      }
      
      .products .box .btn:hover {
         background: #0056b3;
      }
      
      .products .box .fas.fa-heart {
         position: absolute;
         top: 15px;
         right: 15px;
         color: #ff4757;
         background: white;
         padding: 8px;
         border-radius: 50%;
         cursor: pointer;
         border: 1px solid #eee;
         font-size: 18px;
      }
      
      .products .box .fas.fa-heart:hover {
         background: #ff4757;
         color: white;
      }
      
      .products .box .fas.fa-eye {
         position: absolute;
         top: 55px;
         right: 15px;
         color: #007bff;
         background: white;
         padding: 8px;
         border-radius: 50%;
         cursor: pointer;
         border: 1px solid #eee;
         font-size: 18px;
      }
      
      .products .box .fas.fa-eye:hover {
         background: #007bff;
         color: white;
      }
      
      .empty {
         text-align: center;
         font-size: 18px;
         color: #666;
         padding: 40px;
         background: white;
         border-radius: 10px;
         margin: 30px auto;
         max-width: 600px;
         box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      }
      
      @media (max-width: 768px) {
         .box-container {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 0 15px;
         }
         
         .products .box {
            padding: 15px;
         }
         
         .products .box img {
            height: 160px;
         }
         
         .heading {
            font-size: 24px;
         }
      }
      
      @media (max-width: 480px) {
         .box-container {
            grid-template-columns: 1fr;
         }
      }
   </style>

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="products">

   <h1 class="heading">category</h1>

   <div class="box-container">

   <?php
     $category = $_GET['category'];
     $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE '%{$category}%'"); 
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
      <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
      <div class="name"><?= $fetch_product['name']; ?></div>
      <div class="flex">
         <div class="price"><spanRs.</span><?= $fetch_product['price']; ?></div>
         <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
      </div>
      <input type="submit" value="add to cart" class="btn" name="add_to_cart">
   </form>
   <?php
      }
   }else{
      echo '<p class="empty">no products found!</p>';
   }
   ?>

   </div>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>