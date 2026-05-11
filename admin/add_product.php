<?php include 'admin_header.php'; 
// HANDLE SUBMIT
if(isset($_POST['submit'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];
    $desc = $conn->real_escape_string($_POST['description']);
    $discount = $_POST['discount'];
    
    // BRAND LOGIC
    $brand_input = trim($_POST['new_brand']);
    $brand_select = $_POST['brand_select'];
    $final_brand = !empty($brand_input) ? $brand_input : $brand_select;

    if (!empty($brand_input)) {
        $check = $conn->query("SELECT * FROM brands WHERE brand_name = '$brand_input'");
        if ($check->num_rows == 0) { $conn->query("INSERT INTO brands (brand_name) VALUES ('$brand_input')"); }
    }

    // IMAGE UPLOAD
    $target_dir = "../image/products/";
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $db_image_path = "image/products/" . $file_name;

    // CAPTURE NEW FIELDS
    $stock = $_POST['stock_quantity'];
    $season = $_POST['season'];
    $is_bogo = isset($_POST['is_bogo']) ? 1 : 0;
    
    // FIXED: CHECK IF 'available_sizes' IS SET BEFORE ACCESSING
    $sizes = isset($_POST['available_sizes']) ? $conn->real_escape_string($_POST['available_sizes']) : '';

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $file_name)) {
        $sql = "INSERT INTO products (name, brand, category_id, price, discount_percent, description, image_main, stock_quantity, season, is_bogo, available_sizes) 
                VALUES ('$name', '$final_brand', '$cat_id', '$price', '$discount', '$desc', '$db_image_path', '$stock', '$season', '$is_bogo', '$sizes')";
        
        if ($conn->query($sql)) {
            $product_id = $conn->insert_id;

            // GALLERY UPLOAD
            if(isset($_FILES['gallery']['name']) && count($_FILES['gallery']['name']) > 0) {
                foreach($_FILES['gallery']['name'] as $key => $val) {
                    $g_name = $_FILES['gallery']['name'][$key];
                    $g_tmp  = $_FILES['gallery']['tmp_name'][$key];
                    if(!empty($g_name)){
                        $new_g_name = time() . "_g" . $key . "_" . basename($g_name);
                        move_uploaded_file($g_tmp, $target_dir . $new_g_name);
                        $g_db_path = "image/products/" . $new_g_name;
                        $conn->query("INSERT INTO product_images (product_id, image_path) VALUES ('$product_id', '$g_db_path')");
                    }
                }
            }
            $msg = "✅ Product and Gallery Uploaded!";
        } else {
            $msg = "❌ Error: " . $conn->error;
        }
    }
}
?>

<div class="container-fluid">
    <h2 class="fw-bold mb-4">Publish New Collection</h2>
    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card p-4">
                    <h5 class="mb-4 text-muted small fw-bold">BASIC INFORMATION</h5>
                    <div class="mb-3"><label class="form-label fw-bold">Name</label><input type="text" name="name" class="form-control py-2" required></div>
                    <div class="mb-3"><label class="form-label fw-bold">Description</label><textarea name="description" class="form-control" rows="6"></textarea></div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3"><label class="form-label fw-bold">Price (₹)</label><input type="number" name="price" class="form-control" required></div>
                        <div class="col-md-4 mb-3"><label class="form-label fw-bold">Discount (%)</label><input type="number" name="discount" class="form-control" value="0"></div>
                        <div class="col-md-4 mb-3"><label class="form-label fw-bold text-danger">Stock Quantity</label><input type="number" name="stock_quantity" class="form-control" value="10" required></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Available Sizes (Optional)</label>
                        <input type="text" name="available_sizes" class="form-control" placeholder="e.g. S, M, L or 6, 7, 8 (Leave empty for default)">
                        <small class="text-muted">Enter specific sizes separated by commas to limit selection.</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 mb-4">
                    <h5 class="mb-4 text-muted small fw-bold">ORGANIZATION</h5>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Product Category</label>
                        <select name="category_id" class="form-select py-2" required>
                            <option value="">-- Select Category --</option>
                            <?php 
                            $parents = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL GROUP BY name ORDER BY name ASC");
                            while($p = $parents->fetch_assoc()): ?>
                                <optgroup label="<?php echo htmlspecialchars($p['name']); ?>">
                                    <?php 
                                    $pid = $p['category_id'];
                                    $subs = $conn->query("SELECT * FROM categories WHERE parent_id = $pid GROUP BY name ORDER BY name ASC");
                                    while($s = $subs->fetch_assoc()): ?>
                                        <option value="<?php echo $s['category_id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                                    <?php endwhile; ?>
                                </optgroup>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Season Collection</label>
                        <select name="season" class="form-select">
                            <option value="All">All Year Round</option>
                            <option value="Summer">Summer Collection</option>
                            <option value="Winter">Winter Collection</option>
                        </select>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_bogo" value="1" class="form-check-input" id="bogoCheck">
                        <label class="form-check-label fw-bold text-primary" for="bogoCheck">Activate "Buy 1 Get 1 Free"</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Brand</label>
                        <select name="brand_select" class="form-select mb-2">
                            <option value="">-- Choose Existing --</option>
                            <?php $brands = $conn->query("SELECT * FROM brands ORDER BY brand_name ASC");
                            while($b = $brands->fetch_assoc()) echo "<option value='".$b['brand_name']."'>".$b['brand_name']."</option>"; ?>
                        </select>
                        <input type="text" name="new_brand" class="form-control py-2" placeholder="OR Type New Brand">
                    </div>
                </div>

                <div class="card p-4 mb-4">
                    <h5 class="mb-3 text-muted small fw-bold">MEDIA CONTENT</h5>
                    <label class="fw-bold text-muted small mb-2">Main Thumbnail</label>
                    <input type="file" name="image" class="form-control mb-3" required>
                    
                    <label class="fw-bold text-muted small mb-2">Gallery Images (Angles)</label>
                    <input type="file" name="gallery[]" multiple class="form-control">
                </div>
                <button type="submit" name="submit" class="btn btn-primary w-100 py-3">PUBLISH TO STORE</button>
            </div>
        </div>
    </form>
</div>
<?php include 'admin_footer.php'; ?>