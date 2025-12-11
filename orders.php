<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Orders</title>
   
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <!-- orders page specific styles -->
   <style>
        .orders-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            min-height: 70vh;
        }

        .orders-section .heading {
            font-size: 3.5rem;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 1rem;
            position: relative;
            padding-bottom: 1rem;
            font-weight: 700;
        }

        .orders-section .heading:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, #3498db, #9b59b6);
            border-radius: 2px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.6rem;
            color: #7f8c8d;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .orders-container {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
        }

        .order-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #e8e8e8;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .order-header {
            background: linear-gradient(to right, #3498db, #9b59b6);
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .order-header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .order-id {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .order-date {
            font-size: 1.4rem;
            opacity: 0.9;
        }

        .order-status {
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-size: 1.4rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: rgba(255, 255, 255, 0.2);
            color: #ffeb3b;
        }

        .status-completed {
            background: rgba(255, 255, 255, 0.2);
            color: #4caf50;
        }

        .order-body {
            padding: 2rem;
        }

        .order-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .order-info-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-label {
            font-size: 1.3rem;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .info-value {
            font-size: 1.6rem;
            color: #2c3e50;
            font-weight: 500;
            line-height: 1.4;
        }

        .info-value.address {
            font-size: 1.4rem;
            color: #34495e;
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 3px solid #3498db;
        }

        .order-products {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .products-label {
            font-size: 1.4rem;
            color: #3498db;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .products-list {
            font-size: 1.5rem;
            color: #2c3e50;
            line-height: 1.6;
        }

        .order-footer {
            border-top: 1px solid #e8e8e8;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
        }

        .total-amount {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .amount-label {
            font-size: 1.6rem;
            color: #7f8c8d;
            font-weight: 600;
        }

        .amount-value {
            font-size: 2.4rem;
            color: #e74c3c;
            font-weight: 700;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 1.5rem;
            color: #2c3e50;
            font-weight: 500;
        }

        .payment-method i {
            color: #3498db;
        }

        /* Empty State */
        .orders-empty {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }

        .orders-empty i {
            font-size: 6rem;
            color: #bdc3c7;
            margin-bottom: 2rem;
            opacity: 0.7;
        }

        .orders-empty h3 {
            font-size: 2.4rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .orders-empty p {
            font-size: 1.6rem;
            color: #7f8c8d;
            margin-bottom: 2rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        .orders-empty a {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem 2.5rem;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 1.6rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .orders-empty a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        /* Login Required Message */
        .login-required {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }

        .login-required i {
            font-size: 6rem;
            color: #f39c12;
            margin-bottom: 2rem;
        }

        .login-required h3 {
            font-size: 2.4rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .login-required p {
            font-size: 1.6rem;
            color: #7f8c8d;
            margin-bottom: 2rem;
        }

        .login-required a {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1.2rem 3rem;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 1.6rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-required a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .orders-section {
                padding: 2rem 1rem;
            }
            
            .orders-section .heading {
                font-size: 2.8rem;
            }
            
            .order-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .order-footer {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
            }
            
            .order-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 450px) {
            .orders-section .heading {
                font-size: 2.4rem;
            }
            
            .orders-empty h3,
            .login-required h3 {
                font-size: 2rem;
            }
            
            .orders-empty i,
            .login-required i {
                font-size: 5rem;
            }
            
            .amount-value {
                font-size: 2rem;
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

        .order-card {
            animation: fadeInUp 0.5s ease-out;
        }

        /* Print Styles */
        @media print {
            .order-card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .order-header {
                background: #f8f9fa !important;
                color: #2c3e50 !important;
                -webkit-print-color-adjust: exact;
            }
        }
   </style>

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="orders-section">

   <h1 class="heading">My Orders</h1>
   <p class="section-subtitle">View all your past and current orders here. Track your order status and details.</p>

   <div class="orders-container">

   <?php
      if($user_id == ''){
   ?>
   <div class="login-required">
      <i class="fas fa-sign-in-alt"></i>
      <h3>Login Required</h3>
      <p>Please login to view your orders</p>
      <a href="user_login.php"><i class="fas fa-sign-in-alt"></i> Login Now</a>
   </div>
   <?php
      }else{
         $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY placed_on DESC");
         $select_orders->execute([$user_id]);
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="order-card">
      <div class="order-header">
         <div class="order-header-left">
            <div class="order-id">Order #<?= $fetch_orders['id']; ?></div>
            <div class="order-date"><i class="far fa-calendar-alt"></i> <?= $fetch_orders['placed_on']; ?></div>
         </div>
         <div class="order-status status-<?= $fetch_orders['payment_status']; ?>">
            <?= $fetch_orders['payment_status']; ?>
         </div>
      </div>
      
      <div class="order-body">
         <div class="order-grid">
            <div class="order-info-group">
               <div class="info-label">Customer Name</div>
               <div class="info-value"><?= $fetch_orders['name']; ?></div>
            </div>
            <div class="order-info-group">
               <div class="info-label">Email Address</div>
               <div class="info-value"><?= $fetch_orders['email']; ?></div>
            </div>
            <div class="order-info-group">
               <div class="info-label">Phone Number</div>
               <div class="info-value"><?= $fetch_orders['number']; ?></div>
            </div>
         </div>
         
         <div class="order-info-group">
            <div class="info-label">Delivery Address</div>
            <div class="info-value address"><?= $fetch_orders['address']; ?></div>
         </div>
         
         <div class="order-products">
            <div class="products-label">
               <i class="fas fa-shopping-bag"></i> Ordered Products
            </div>
            <div class="products-list">
               <?= str_replace(' - ', '<br>', $fetch_orders['total_products']); ?>
            </div>
         </div>
      </div>
      
      <div class="order-footer">
         <div class="total-amount">
            <div class="amount-label">Total Amount:</div>
            <div class="amount-value">Rs.<?= $fetch_orders['total_price']; ?>/-</div>
         </div>
         <div class="payment-method">
            <i class="fas fa-credit-card"></i>
            <span><?= $fetch_orders['method']; ?></span>
         </div>
      </div>
   </div>
   <?php
         }
         }else{
   ?>
   <div class="orders-empty">
      <i class="fas fa-shopping-bag"></i>
      <h3>No Orders Yet</h3>
      <p>You haven't placed any orders yet. Start shopping to see your orders here.</p>
      <a href="shop.php"><i class="fas fa-shopping-cart"></i> Start Shopping</a>
   </div>
   <?php
         }
      }
   ?>

   </div>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

<script>
   // Add status classes dynamically
   document.querySelectorAll('.status-pending').forEach(el => {
      el.classList.add('status-pending');
   });
   
   document.querySelectorAll('.status-completed').forEach(el => {
      el.classList.add('status-completed');
   });
</script>

</body>
</html>