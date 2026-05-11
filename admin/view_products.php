<?php include 'admin_header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Inventory Management</h2>
    <a href="add_product.php" class="btn btn-primary shadow-sm" style="background:var(--primary-teal); border:none;"><i class="fas fa-plus"></i> New Item</a>
</div>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4">Product Details</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sql = "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id DESC";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="px-4">
                        <div class="d-flex align-items-center">
                            <img src="../<?php echo $row['image_main']; ?>" class="rounded me-3" style="width: 45px; height: 45px; object-fit: cover;">
                            <div><h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($row['name']); ?></h6></div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($row['brand']); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['cat_name']); ?></span></td>
                    <td class="fw-bold">₹<?php echo number_format($row['price']); ?></td>
                    <td class="text-end px-4">
                        <a href="edit_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                        <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>