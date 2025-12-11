<?php
   if(isset($message)){
      foreach($message as $message){
         echo '
         <div class="message">
            <span>'.$message.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
         </div>
         ';
      }
   }
?>

<style>
    /* PROFILE DROPDOWN FIX - Simple & Clean */
    .profile {
        position: absolute;
        top: 55px;
        right: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 20px;
        width: 200px;
        text-align: center;
        border: 1px solid #ddd;
        display: none;
        z-index: 1000;
    }
    
    .profile.active {
        display: block;
    }
    
    .profile p {
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        font-size: 16px;
    }
    
    .profile .btn {
        display: block;
        width: 100%;
        padding: 8px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        margin-bottom: 10px;
        font-size: 14px;
    }
    
    .profile .btn:hover {
        background: #2980b9;
    }
    
    .profile .flex-btn {
        display: flex;
        gap: 8px;
        margin-bottom: 15px;
    }
    
    .profile .option-btn {
        flex: 1;
        padding: 8px;
        background: #f8f9fa;
        color: #333;
        text-decoration: none;
        border-radius: 4px;
        font-size: 13px;
        border: 1px solid #ddd;
    }
    
    .profile .option-btn:hover {
        background: #e9ecef;
    }
    
    .profile .delete-btn {
        display: block;
        width: 100%;
        padding: 8px;
        background: #e74c3c;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
    }
    
    .profile .delete-btn:hover {
        background: #c0392b;
    }
    
    /* Simple icon styling */
    .icons {
        display: flex;
        gap: 15px;
    }
    
    #user-btn {
        cursor: pointer;
        font-size: 18px;
    }
</style>

<script>
    // Simple toggle for profile dropdown
    document.getElementById('user-btn').addEventListener('click', function() {
        document.querySelector('.profile').classList.toggle('active');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const profile = document.querySelector('.profile');
        const userBtn = document.getElementById('user-btn');
        
        if (!profile.contains(event.target) && !userBtn.contains(event.target)) {
            profile.classList.remove('active');
        }
    });
</script>

<header class="header">

   <section class="flex">

      <a href="../admin/dashboard.php" class="logo">Admin<span>Panel</span></a>

      <nav class="navbar">
         <a href="../admin/dashboard.php">home</a>
         <a href="../admin/products.php">products</a>
         <a href="../admin/placed_orders.php">orders</a>
         <a href="../admin/admin_accounts.php">admins</a>
         <a href="../admin/users_accounts.php">users</a>
         <a href="../admin/messages.php">messages</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `admins` WHERE id = ?");
            $select_profile->execute([$admin_id]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p><?= $fetch_profile['name']; ?></p>
         <a href="../admin/update_profile.php" class="btn">update profile</a>
         <div class="flex-btn">
            <a href="../admin/register_admin.php" class="option-btn">register</a>
            <a href="../admin/admin_login.php" class="option-btn">login</a>
         </div>
         <a href="../components/admin_logout.php" class="delete-btn" onclick="return confirm('logout from the website?');">logout</a> 
      </div>

   </section>

</header>