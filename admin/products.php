<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
};

if(isset($_POST['add_product'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $details = $_POST['details'];
   $details = filter_var($details, FILTER_SANITIZE_STRING);

   $image_01 = $_FILES['image_01']['name'];
   $image_01 = filter_var($image_01, FILTER_SANITIZE_STRING);
   $image_size_01 = $_FILES['image_01']['size'];
   $image_tmp_name_01 = $_FILES['image_01']['tmp_name'];
   $image_folder_01 = '../uploaded_img/'.$image_01;

   $image_02 = $_FILES['image_02']['name'];
   $image_02 = filter_var($image_02, FILTER_SANITIZE_STRING);
   $image_size_02 = $_FILES['image_02']['size'];
   $image_tmp_name_02 = $_FILES['image_02']['tmp_name'];
   $image_folder_02 = '../uploaded_img/'.$image_02;

   $image_03 = $_FILES['image_03']['name'];
   $image_03 = filter_var($image_03, FILTER_SANITIZE_STRING);
   $image_size_03 = $_FILES['image_03']['size'];
   $image_tmp_name_03 = $_FILES['image_03']['tmp_name'];
   $image_folder_03 = '../uploaded_img/'.$image_03;

   $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
   $select_products->execute([$name]);

   if($select_products->rowCount() > 0){
      $message[] = 'product name already exist!';
   }else{

      $insert_products = $conn->prepare("INSERT INTO `products`(name, details, price, image_01, image_02, image_03) VALUES(?,?,?,?,?,?)");
      $insert_products->execute([$name, $details, $price, $image_01, $image_02, $image_03]);

      if($insert_products){
         if($image_size_01 > 2000000 OR $image_size_02 > 2000000 OR $image_size_03 > 2000000){
            $message[] = 'image size is too large!';
         }else{
            move_uploaded_file($image_tmp_name_01, $image_folder_01);
            move_uploaded_file($image_tmp_name_02, $image_folder_02);
            move_uploaded_file($image_tmp_name_03, $image_folder_03);
            $message[] = 'new product added!';
         }

      }

   }  

};

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_product_image = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
   $delete_product_image->execute([$delete_id]);
   $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
   unlink('../uploaded_img/'.$fetch_delete_image['image_01']);
   unlink('../uploaded_img/'.$fetch_delete_image['image_02']);
   unlink('../uploaded_img/'.$fetch_delete_image['image_03']);
   $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ?");
   $delete_product->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE pid = ?");
   $delete_wishlist->execute([$delete_id]);
   header('location:products.php');
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Product Management - Admin Panel</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <link rel="stylesheet" href="../css/admin_style2.css">

   <!-- Product Management Specific Styles -->
   <style>
        .products-management {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h1 {
            font-size: 3.5rem;
            color: #2c3e50;
            margin-bottom: 1rem;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .section-header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            border-radius: 2px;
        }

        /* Add Product Form */
        .add-product-section {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            margin-bottom: 4rem;
            border: 1px solid #e8e8e8;
        }

        .add-product-form {
            max-width: 100%;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.8rem;
        }

        .form-group label span {
            color: #e74c3c;
        }

        .form-control {
            width: 100%;
            padding: 1.2rem 1.5rem;
            font-size: 1.4rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #95a5a6;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-input-custom {
            background: #f8f9fa;
            border: 2px dashed #3498db;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-custom:hover {
            background: #e8f4fc;
            border-color: #2980b9;
        }

        .file-input-custom i {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 1rem;
            display: block;
        }

        .file-input-custom span {
            font-size: 1.4rem;
            color: #2c3e50;
            display: block;
            margin-bottom: 0.5rem;
        }

        .file-input-custom small {
            font-size: 1.2rem;
            color: #7f8c8d;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .form-actions {
            text-align: center;
            margin-top: 2rem;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            border: none;
            padding: 1.4rem 3rem;
            font-size: 1.6rem;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #27ae60, #219653);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.3);
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            border: 1px solid #e8e8e8;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .product-image {
            height: 220px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-id {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .product-content {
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

        .product-price {
            font-size: 2.4rem;
            color: #e74c3c;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: baseline;
            gap: 0.3rem;
        }

        .currency {
            font-size: 1.8rem;
            color: #7f8c8d;
        }

        .price-amount {
            font-size: 2.4rem;
        }

        .price-suffix {
            font-size: 1.6rem;
            color: #7f8c8d;
        }

        .product-details {
            font-size: 1.4rem;
            color: #34495e;
            line-height: 1.6;
            margin-bottom: 2rem;
            height: 80px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .product-actions {
            display: flex;
            gap: 1rem;
        }

        .action-btn {
            flex: 1;
            padding: 1rem;
            font-size: 1.4rem;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .update-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .update-btn:hover {
            background: linear-gradient(135deg, #2980b9, #1f618d);
            transform: translateY(-2px);
        }

        .delete-btn {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .delete-btn:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-2px);
        }

        /* Empty State */
        .products-empty {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            grid-column: 1 / -1;
        }

        .products-empty i {
            font-size: 6rem;
            color: #bdc3c7;
            margin-bottom: 2rem;
            opacity: 0.7;
        }

        .products-empty h3 {
            font-size: 2.4rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .products-empty p {
            font-size: 1.6rem;
            color: #7f8c8d;
            margin-bottom: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .products-management {
                padding: 1rem;
            }
            
            .section-header h1 {
                font-size: 2.8rem;
            }
            
            .add-product-section {
                padding: 2rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 2rem;
            }
            
            .product-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header h1 {
                font-size: 2.4rem;
            }
            
            .submit-btn {
                width: 100%;
                justify-content: center;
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

        .add-product-section,
        .product-card {
            animation: fadeInUp 0.5s ease-out;
        }

        /* File Input Preview */
        .file-preview {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .file-preview-item {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #3498db;
            position: relative;
        }

        .file-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .file-preview-item .remove-file {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(231, 76, 60, 0.9);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
        }
   </style>

</head>
<body>

<?php include '../components/admin_header.php'; ?>

<div class="products-management">
    
    <!-- Add Product Section -->
    <section class="add-product-section">
        <div class="section-header">
            <h1>Add New Product</h1>
            <p style="color: #7f8c8d; font-size: 1.5rem; max-width: 600px; margin: 0 auto;">Fill in the product details below to add a new item to your store</p>
        </div>
        
        <form action="" method="post" class="add-product-form" enctype="multipart/form-data" id="productForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Product Name <span>*</span></label>
                    <input type="text" id="name" name="name" class="form-control" required 
                           maxlength="100" placeholder="Enter product name (e.g., iPhone 15 Pro Max)">
                </div>
                
                <div class="form-group">
                    <label for="price">Product Price (in Rs.) <span>*</span></label>
                    <input type="number" id="price" name="price" class="form-control" required 
                           min="0" max="9999999999" placeholder="Enter price in Nepali Rupees" 
                           onkeypress="if(this.value.length == 10) return false;">
                    <small style="color: #7f8c8d; font-size: 1.2rem; margin-top: 0.5rem; display: block;">
                        Enter price without currency symbol
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="image_01">Main Product Image <span>*</span></label>
                    <div class="file-input-wrapper">
                        <input type="file" id="image_01" name="image_01" accept="image/jpg, image/jpeg, image/png, image/webp" required>
                        <div class="file-input-custom" id="image01Preview">
                            <i class="fas fa-image"></i>
                            <span>Click to upload main image</span>
                            <small>JPG, PNG, WebP (Max 2MB)</small>
                        </div>
                    </div>
                    <div class="file-preview" id="preview01"></div>
                </div>
                
                <div class="form-group">
                    <label for="image_02">Second Product Image <span>*</span></label>
                    <div class="file-input-wrapper">
                        <input type="file" id="image_02" name="image_02" accept="image/jpg, image/jpeg, image/png, image/webp" required>
                        <div class="file-input-custom" id="image02Preview">
                            <i class="fas fa-image"></i>
                            <span>Click to upload second image</span>
                            <small>JPG, PNG, WebP (Max 2MB)</small>
                        </div>
                    </div>
                    <div class="file-preview" id="preview02"></div>
                </div>
                
                <div class="form-group">
                    <label for="image_03">Third Product Image <span>*</span></label>
                    <div class="file-input-wrapper">
                        <input type="file" id="image_03" name="image_03" accept="image/jpg, image/jpeg, image/png, image/webp" required>
                        <div class="file-input-custom" id="image03Preview">
                            <i class="fas fa-image"></i>
                            <span>Click to upload third image</span>
                            <small>JPG, PNG, WebP (Max 2MB)</small>
                        </div>
                    </div>
                    <div class="file-preview" id="preview03"></div>
                </div>
                
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="details">Product Description <span>*</span></label>
                    <textarea id="details" name="details" class="form-control" required 
                              maxlength="500" placeholder="Enter detailed product description..." 
                              rows="6"></textarea>
                    <small style="color: #7f8c8d; font-size: 1.2rem; margin-top: 0.5rem; display: block;">
                        Max 500 characters. Describe features, specifications, etc.
                    </small>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="submit-btn" name="add_product">
                    <i class="fas fa-plus-circle"></i> Add Product
                </button>
            </div>
        </form>
    </section>
    
    <!-- Products List Section -->
    <section class="show-products">
        <div class="section-header">
            <h1>Manage Products</h1>
            <p style="color: #7f8c8d; font-size: 1.5rem; max-width: 600px; margin: 0 auto;">View, update, or delete your existing products</p>
        </div>
        
        <div class="products-grid">
            <?php
                $select_products = $conn->prepare("SELECT * FROM `products` ORDER BY id DESC");
                $select_products->execute();
                if($select_products->rowCount() > 0){
                    while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){ 
            ?>
            <div class="product-card">
                <div class="product-id">ID: <?= $fetch_products['id']; ?></div>
                <div class="product-image">
                    <img src="../uploaded_img/<?= $fetch_products['image_01']; ?>" alt="<?= $fetch_products['name']; ?>">
                </div>
                <div class="product-content">
                    <h3 class="product-name"><?= $fetch_products['name']; ?></h3>
                    
                    <div class="product-price">
                        <span class="currency">Rs.</span>
                        <span class="price-amount"><?= number_format($fetch_products['price']); ?></span>
                        <span class="price-suffix">/-</span>
                    </div>
                    
                    <p class="product-details"><?= $fetch_products['details']; ?></p>
                    
                    <div class="product-actions">
                        <a href="update_product.php?update=<?= $fetch_products['id']; ?>" class="action-btn update-btn">
                            <i class="fas fa-edit"></i> Update
                        </a>
                        <a href="products.php?delete=<?= $fetch_products['id']; ?>" 
                           class="action-btn delete-btn" 
                           onclick="return confirmDelete(<?= $fetch_products['id']; ?>, '<?= addslashes($fetch_products['name']); ?>')">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php
                    }
                }else{
            ?>
            <div class="products-empty">
                <i class="fas fa-box-open"></i>
                <h3>No Products Yet</h3>
                <p>You haven't added any products yet. Start by adding your first product above!</p>
            </div>
            <?php
                }
            ?>
        </div>
    </section>
</div>

<script src="../js/admin_script.js"></script>

<script>
    // File preview functionality
    function setupFilePreview(inputId, previewId, previewContainerId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const previewContainer = document.getElementById(previewContainerId);
        
        if (input && preview) {
            preview.addEventListener('click', () => input.click());
            
            input.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        previewContainer.innerHTML = `
                            <div class="file-preview-item">
                                <img src="${e.target.result}" alt="Preview">
                                <div class="remove-file" onclick="removeFilePreview('${previewContainerId}')">
                                    <i class="fas fa-times"></i>
                                </div>
                            </div>
                        `;
                    }
                    
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    }
    
    function removeFilePreview(containerId) {
        const container = document.getElementById(containerId);
        const inputId = containerId.replace('preview', 'image_');
        const input = document.getElementById(inputId);
        
        if (container) container.innerHTML = '';
        if (input) input.value = '';
    }
    
    // Initialize file previews
    document.addEventListener('DOMContentLoaded', function() {
        setupFilePreview('image_01', 'image01Preview', 'preview01');
        setupFilePreview('image_02', 'image02Preview', 'preview02');
        setupFilePreview('image_03', 'image03Preview', 'preview03');
        
        // Character counter for textarea
        const textarea = document.getElementById('details');
        if (textarea) {
            const counter = document.createElement('div');
            counter.style.cssText = 'text-align: right; font-size: 1.2rem; color: #7f8c8d; margin-top: 0.5rem;';
            textarea.parentNode.insertBefore(counter, textarea.nextSibling);
            
            function updateCounter() {
                const remaining = 500 - textarea.value.length;
                counter.textContent = `${remaining} characters remaining`;
                counter.style.color = remaining < 50 ? '#e74c3c' : '#7f8c8d';
            }
            
            textarea.addEventListener('input', updateCounter);
            updateCounter();
        }
        
        // Price formatting
        const priceInput = document.getElementById('price');
        if (priceInput) {
            priceInput.addEventListener('blur', function() {
                if (this.value) {
                    this.value = parseInt(this.value).toString();
                }
            });
        }
        
        // Form validation
        const form = document.getElementById('productForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const price = document.getElementById('price').value;
                if (price && parseInt(price) < 0) {
                    e.preventDefault();
                    alert('Price cannot be negative');
                    return false;
                }
                
                // Check file sizes (client-side check)
                const files = ['image_01', 'image_02', 'image_03'];
                let hasLargeFile = false;
                
                files.forEach(fileId => {
                    const fileInput = document.getElementById(fileId);
                    if (fileInput.files[0] && fileInput.files[0].size > 2000000) {
                        hasLargeFile = true;
                    }
                });
                
                if (hasLargeFile) {
                    e.preventDefault();
                    alert('Image size is too large! Maximum size is 2MB per image.');
                    return false;
                }
            });
        }
    });
    
    // Enhanced delete confirmation
    function confirmDelete(productId, productName) {
        return Swal.fire({
            title: 'Delete Product?',
            html: `<p>Are you sure you want to delete <strong>"${productName}"</strong>?</p>
                  <p class="swal-warning">This action cannot be undone!</p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'swal-popup',
                title: 'swal-title',
                htmlContainer: 'swal-html',
                confirmButton: 'swal-confirm',
                cancelButton: 'swal-cancel'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `products.php?delete=${productId}`;
            }
        });
    }
    
    // Add SweetAlert if not already loaded
    if (typeof Swal === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
        document.head.appendChild(script);
    }
    
    // Add custom SweetAlert styles
    const style = document.createElement('style');
    style.textContent = `
        .swal-popup {
            border-radius: 15px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .swal-title {
            font-size: 2.4rem;
            color: #2c3e50;
        }
        .swal-html {
            font-size: 1.6rem;
            color: #34495e;
        }
        .swal-warning {
            color: #e74c3c;
            font-weight: 600;
            margin-top: 1rem;
            padding: 1rem;
            background: rgba(231, 76, 60, 0.1);
            border-radius: 8px;
        }
        .swal-confirm {
            font-size: 1.4rem;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 8px;
        }
        .swal-cancel {
            font-size: 1.4rem;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 8px;
        }
    `;
    document.head.appendChild(style);
</script>

</body>
</html>