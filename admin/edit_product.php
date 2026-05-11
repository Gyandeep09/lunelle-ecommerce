<?php include 'admin_header.php'; 
$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE product_id = $id")->fetch_assoc();
$gallery = $conn->query("SELECT * FROM product_images WHERE product_id = $id");

// 1. DELETE GALLERY IMAGE LOGIC
if(isset($_GET['del_img'])) {
    $img_id = $_GET['del_img'];
    $conn->query("DELETE FROM product_images WHERE image_id = $img_id");
    echo "<script>window.location.href='edit_product.php?id=$id';</script>";
}

// 2. HANDLE UPDATE
if(isset($_POST['update'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $brand = $conn->real_escape_string($_POST['brand']);
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $desc = $conn->real_escape_string($_POST['description']);
    $stock = $_POST['stock_quantity'];
    $season = $_POST['season'];
    $is_bogo = isset($_POST['is_bogo']) ? 1 : 0;
    $sizes = $conn->real_escape_string($_POST['available_sizes']);

    // Update Main Image if provided
    $img_sql = "";
    if(!empty($_FILES["image"]["name"])) {
        $target_file = "../image/products/" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $db_path = "image/products/" . basename($_FILES["image"]["name"]);
        $img_sql = ", image_main='$db_path'";
    }

    $sql = "UPDATE products SET name='$name', brand='$brand', category_id='$cat_id', price='$price', discount_percent='$discount', description='$desc', stock_quantity='$stock', season='$season', is_bogo='$is_bogo', available_sizes='$sizes' $img_sql WHERE product_id=$id";
    
    if($conn->query($sql)) {
        // Handle New Gallery Images
        if(isset($_FILES['gallery']['name']) && count($_FILES['gallery']['name']) > 0) {
            foreach($_FILES['gallery']['name'] as $key => $val) {
                $g_name = $_FILES['gallery']['name'][$key];
                $g_tmp  = $_FILES['gallery']['tmp_name'][$key];
                if(!empty($g_name)){
                    $new_g_name = time() . "_g" . $key . "_" . basename($g_name);
                    move_uploaded_file($g_tmp, "../image/products/" . $new_g_name);
                    $g_db_path = "image/products/" . $new_g_name;
                    $conn->query("INSERT INTO product_images (product_id, image_path) VALUES ('$id', '$g_db_path')");
                }
            }
        }
        echo "<script>alert('✅ Product Updated Successfully'); window.location.href='view_products.php';</script>";
    }
}
?>

<div class="container-fluid">
    <h2 class="fw-bold mb-4">Edit Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card p-4">
                    <h5 class="mb-4 text-muted small fw-bold">BASIC INFORMATION</h5>
                    <div class="mb-3"><label class="fw-bold">Name</label><input type="text" name="name" value="<?php echo $product['name']; ?>" class="form-control" required></div>
                    <div class="mb-3"><label class="fw-bold">Description</label><textarea name="description" class="form-control" rows="6"><?php echo $product['description']; ?></textarea></div>
                    <div class="row">
                        <div class="col-md-4 mb-3"><label class="fw-bold">Price (₹)</label><input type="number" name="price" value="<?php echo $product['price']; ?>" class="form-control" required></div>
                        <div class="col-md-4 mb-3"><label class="fw-bold">Discount (%)</label><input type="number" name="discount" value="<?php echo $product['discount_percent']; ?>" class="form-control"></div>
                        <div class="col-md-4 mb-3"><label class="fw-bold text-danger">Stock</label><input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" class="form-control" required></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Available Sizes (Specific)</label>
                        <input type="text" name="available_sizes" value="<?php echo $product['available_sizes']; ?>" class="form-control" placeholder="e.g. S, M, L (Empty = All)">
                    </div>
                </div>

                <div class="card p-4 mt-4">
                    <h5 class="mb-3 fw-bold">Manage Gallery (Angles)</h5>
                    <div class="d-flex gap-3 flex-wrap mb-3">
                        <?php 
                        // Re-fetch gallery to show updates
                        $gallery = $conn->query("SELECT * FROM product_images WHERE product_id = $id");
                        while($img = $gallery->fetch_assoc()): ?>
                            <div class="position-relative">
                                <img src="../<?php echo $img['image_path']; ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                                <a href="edit_product.php?id=<?php echo $id; ?>&del_img=<?php echo $img['image_id']; ?>" 
                                   class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-decoration-none"
                                   onclick="return confirm('Delete this image?');">X</a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <label class="fw-bold small">Add More Images:</label>
                    <input type="file" name="gallery[]" multiple class="form-control">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 mb-4">
                    <h5 class="mb-4 text-muted small fw-bold">ORGANIZATION</h5>
                    <div class="mb-3">
                        <label class="fw-bold">Category</label>
                        <select name="category_id" class="form-select" required>
                            <?php 
                            $parents = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL GROUP BY name ORDER BY name ASC");
                            while($p = $parents->fetch_assoc()): ?>
                                <optgroup label="<?php echo $p['name']; ?>">
                                    <?php 
                                    $subs = $conn->query("SELECT * FROM categories WHERE parent_id = ".$p['category_id']." GROUP BY name ORDER BY name ASC");
                                    while($s = $subs->fetch_assoc()): ?>
                                        <option value="<?php echo $s['category_id']; ?>" <?php if($s['category_id'] == $product['category_id']) echo 'selected'; ?>><?php echo $s['name']; ?></option>
                                    <?php endwhile; ?>
                                </optgroup>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Season</label>
                        <select name="season" class="form-select">
                            <option value="All" <?php if($product['season']=='All') echo 'selected'; ?>>All Year</option>
                            <option value="Summer" <?php if($product['season']=='Summer') echo 'selected'; ?>>Summer</option>
                            <option value="Winter" <?php if($product['season']=='Winter') echo 'selected'; ?>>Winter</option>
                        </select>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_bogo" value="1" class="form-check-input" <?php if($product['is_bogo']==1) echo 'checked'; ?>>
                        <label class="form-check-label fw-bold text-primary">"Buy 1 Get 1 Free"</label>
                    </div>
                    
                    <div class="mb-3"><label class="fw-bold">Brand</label><input type="text" name="brand" value="<?php echo $product['brand']; ?>" class="form-control"></div>
                </div>

                <div class="card p-4 mb-4 text-center">
                    <h5 class="mb-3 small fw-bold text-start">MAIN IMAGE</h5>
                    <img src="../<?php echo $product['image_main']; ?>" class="rounded mb-3 mx-auto" style="width: 100px;">
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" name="update" class="btn btn-primary w-100 py-3">SAVE UPDATES</button>
            </div>
        </div>
    </form>
</div>
<?php include 'admin_footer.php'; ?>