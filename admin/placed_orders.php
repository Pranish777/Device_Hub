<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

if(isset($_POST['update_payment'])){
   $order_id = $_POST['order_id'];
   $payment_status = $_POST['payment_status'];
   $payment_status = filter_var($payment_status, FILTER_SANITIZE_STRING);
   $update_payment = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
   $update_payment->execute([$payment_status, $order_id]);
   $message[] = 'payment status updated!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
   $delete_order->execute([$delete_id]);
   header('location:placed_orders.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Placed Orders</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style2.css">

   <style>
        /* Simple & Clean Design */
        .orders {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .orders .heading {
            font-size: 2.8rem;
            color: #333;
            text-align: center;
            margin-bottom: 3rem;
            font-weight: 600;
        }
        
        .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .orders .box {
            background: #fff;
            border-radius: 10px;
            padding: 2rem;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .orders .box p {
            font-size: 1.5rem;
            color: #555;
            margin: 1rem 0;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .orders .box p:last-child {
            border-bottom: none;
        }
        
        .orders .box p span {
            color: #333;
            font-weight: 500;
            float: right;
            max-width: 60%;
            text-align: right;
            word-break: break-word;
        }
        
        .orders .select {
            width: 100%;
            padding: 1rem;
            font-size: 1.4rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #fff;
            margin: 1rem 0;
            color: #333;
        }
        
        .orders .select:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .orders .flex-btn {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .orders .option-btn {
            flex: 1;
            padding: 1rem;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.4rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .orders .option-btn:hover {
            background: #2980b9;
        }
        
        .orders .delete-btn {
            flex: 1;
            padding: 1rem;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.4rem;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background 0.2s;
        }
        
        .orders .delete-btn:hover {
            background: #c0392b;
        }
        
        .empty {
            text-align: center;
            padding: 4rem 2rem;
            color: #777;
            font-size: 1.6rem;
            grid-column: 1 / -1;
        }
        
        /* Payment Status Styling */
        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 3px;
            font-size: 1.2rem;
            font-weight: 500;
            margin-left: 0.5rem;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        
        /* Price Highlight */
        .price-highlight {
            color: #27ae60;
            font-weight: 600;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .orders {
                padding: 1rem;
            }
            
            .orders .heading {
                font-size: 2.2rem;
            }
            
            .box-container {
                grid-template-columns: 1fr;
            }
            
            .orders .box p span {
                float: none;
                display: block;
                text-align: left;
                margin-top: 0.3rem;
                max-width: 100%;
            }
        }
   </style>

</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="orders">

<h1 class="heading">Placed Orders</h1>

<div class="box-container">

   <?php
      $select_orders = $conn->prepare("SELECT * FROM `orders`");
      $select_orders->execute();
      if($select_orders->rowCount() > 0){
         while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <p>Order ID: <span>#<?= $fetch_orders['id']; ?></span></p>
      <p>Placed On: <span><?= $fetch_orders['placed_on']; ?></span></p>
      <p>Customer: <span><?= $fetch_orders['name']; ?></span></p>
      <p>Phone: <span><?= $fetch_orders['number']; ?></span></p>
      <p>Address: <span><?= $fetch_orders['address']; ?></span></p>
      <p>Products: <span><?= $fetch_orders['total_products']; ?></span></p>
      <p>Total: <span class="price-highlight">Rs.<?= $fetch_orders['total_price']; ?>/-</span></p>
      <p>Payment Method: <span><?= $fetch_orders['method']; ?></span></p>
      <p>Status: <span class="status-badge status-<?= $fetch_orders['payment_status']; ?>">
         <?= $fetch_orders['payment_status']; ?>
      </span></p>
      
      <form action="" method="post">
         <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
         <select name="payment_status" class="select">
            <option value="" disabled selected>Update Status (Current: <?= $fetch_orders['payment_status']; ?>)</option>
            <option value="pending">Mark as Pending</option>
            <option value="completed">Mark as Completed</option>
         </select>
        <div class="flex-btn">
         <input type="submit" value="Update" class="option-btn" name="update_payment">
         <a href="placed_orders.php?delete=<?= $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('Delete this order?');">
            Delete
         </a>
        </div>
      </form>
   </div>
   <?php
         }
      }else{
         echo '<p class="empty">No orders placed yet!</p>';
      }
   ?>

</div>

</section>

<script src="../js/admin_script.js"></script>

<script>
    // Simple script for status badges
    document.addEventListener('DOMContentLoaded', function() {
        // Add status classes
        const pending = document.querySelectorAll('.status-pending');
        const completed = document.querySelectorAll('.status-completed');
        
        pending.forEach(el => el.classList.add('status-pending'));
        completed.forEach(el => el.classList.add('status-completed'));
    });
</script>

</body>
</html>