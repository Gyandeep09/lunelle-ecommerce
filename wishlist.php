<?php
session_start();
include 'db_connect.php'; 

// 1. Check Login
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];

// 2. Handle Folder Creation
if(isset($_POST['create_folder'])) {
    $fname = $conn->real_escape_string($_POST['folder_name']);
    $conn->query("INSERT INTO wishlist_folders (user_id, folder_name) VALUES ($uid, '$fname')");
    echo "<script>window.location.href='wishlist.php';</script>"; 
    exit();
}

// 3. Handle Folder Deletion
if(isset($_POST['delete_folder'])) {
    $fid = $_POST['folder_id_del'];
    // Unassign items from this folder first
    $conn->query("UPDATE wishlist SET folder_id = NULL WHERE folder_id = '$fid'");
    // Delete the folder
    $conn->query("DELETE FROM wishlist_folders WHERE folder_id = '$fid'");
    header("Location: wishlist.php"); exit();
}

// 4. Fetch Data
// Get Folders
$folders = $conn->query("SELECT * FROM wishlist_folders WHERE user_id=$uid");

// Get Items (Left Join ensures we see items even if folder was deleted)
$items = $conn->query("SELECT w.*, p.name, p.price, p.image_main, p.brand, f.folder_name, f.folder_id as assigned_fid 
                       FROM wishlist w 
                       JOIN products p ON w.product_id = p.product_id 
                       LEFT JOIN wishlist_folders f ON w.folder_id = f.folder_id
                       WHERE w.user_id = $uid");

include 'header.php';
?>

<section id="page-header" class="about-header">
    <h2>#mywishlist</h2>
    <p>Organize your favorite styles</p>
</section>

<div class="wishlist-container" style="padding: 40px 60px; min-height: 60vh;">
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
        <h3 style="font-size: 24px; font-weight: 700;">Saved Items (<?php echo $items->num_rows; ?>)</h3>
        
        <form method="POST" style="display:flex; gap:10px;">
            <input type="text" name="folder_name" placeholder="New Folder Name" required style="padding:8px; border:1px solid #ddd; border-radius:4px; font-size:13px;">
            <button type="submit" name="create_folder" style="padding:8px 15px; background:#088178; color:white; border:none; border-radius:4px; cursor:pointer; font-size:13px;">+ Create</button>
        </form>
    </div>

    <div class="folder-tabs" style="margin-bottom: 30px; display:flex; gap:10px; overflow-x:auto; padding-bottom:10px;">
        <button onclick="filterFolder('all')" class="folder-btn active" id="btn-all">All Items</button>
        
        <button onclick="filterFolder('null')" class="folder-btn" id="btn-null">Uncategorized</button>

        <?php 
        if($folders->num_rows > 0): 
            $folders->data_seek(0); // Reset pointer to be safe
            while($f = $folders->fetch_assoc()): 
        ?>
            <div class="folder-wrapper" style="position:relative; display:inline-block;">
                <button onclick="filterFolder('<?php echo $f['folder_id']; ?>')" class="folder-btn" id="btn-<?php echo $f['folder_id']; ?>">
                    <?php echo $f['folder_name']; ?>
                </button>
                
                <form method="POST" style="position:absolute; top:-8px; right:-8px;">
                    <input type="hidden" name="folder_id_del" value="<?php echo $f['folder_id']; ?>">
                    <button type="submit" name="delete_folder" onclick="return confirm('Delete folder? Items will remain in All Items.')" 
                            style="background:#fff; color:#ff4757; border:1px solid #ddd; border-radius:50%; width:20px; height:20px; font-size:10px; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-times"></i>
                    </button>
                </form>
            </div>
        <?php endwhile; endif; ?>
    </div>

    <div class="pro-container">
        <?php if($items->num_rows > 0): ?>
            <?php while($row = $items->fetch_assoc()): 
                // Determine Folder Class (Use 'null' string if no folder)
                $fid_class = $row['assigned_fid'] ? $row['assigned_fid'] : 'null';
            ?>
                <div class="pro folder-item folder-<?php echo $fid_class; ?>" style="display:block;">
                    
                    <img src="<?php echo $row['image_main']; ?>" alt="" onclick="window.location.href='sproduct.php?product_id=<?php echo $row['product_id']; ?>'">
                    
                    <div class="des">
                        <span><?php echo $row['brand']; ?></span>
                        <h5 onclick="window.location.href='sproduct.php?product_id=<?php echo $row['product_id']; ?>'"><?php echo $row['name']; ?></h5>
                        <p style="font-size:11px; color:#777; margin-bottom:5px;">
                            <i class="fas fa-folder"></i> <?php echo $row['folder_name'] ?? 'Uncategorized'; ?>
                        </p>
                        <h4>₹<?php echo number_format($row['price']); ?></h4>
                    </div>

                    <form method="POST" action="move_wishlist.php" style="margin-top:10px; border-top:1px solid #eee; padding-top:10px;">
                        <input type="hidden" name="wishlist_id" value="<?php echo $row['wishlist_id']; ?>">
                        <select name="folder_id" onchange="this.form.submit()" style="width:100%; font-size:12px; padding:5px; border:1px solid #ddd; border-radius:4px; outline:none;">
                            <option value="">Move to Collection...</option>
                            <?php 
                            if($folders->num_rows > 0) {
                                $folders->data_seek(0);
                                while($f = $folders->fetch_assoc()) {
                                    echo "<option value='".$f['folder_id']."'>".$f['folder_name']."</option>";
                                }
                            }
                            ?>
                        </select>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="width:100%; text-align:center; padding: 50px;">Your wishlist is empty.</p>
        <?php endif; ?>
    </div>
</div>

<style>
    /* 1. Force Grid Layout */
    .pro-container {
        display: flex;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 25px; 
        padding-top: 20px;
    }

    /* 2. Standardize Card Size (4 Items per row) */
    .pro {
        width: 23%;
        min-width: 230px;
        padding: 10px 12px;
        border: 1px solid #eaeaec;
        border-radius: 20px;
        cursor: pointer;
        box-shadow: 20px 20px 30px rgba(0,0,0,0.02);
        transition: 0.2s ease;
        position: relative;
        background: #fff;
    }

    /* 3. Hover Effect */
    .pro:hover {
        box-shadow: 20px 20px 30px rgba(0,0,0,0.06);
        transform: translateY(-5px);
    }

    /* 4. Fix Image Size (Crucial for uniformity) */
    .pro img {
        width: 100%;
        height: 250px; /* Fixed Height */
        object-fit: cover; /* Crop to fit */
        border-radius: 15px;
        margin-bottom: 10px;
    }

    /* 5. Folder Tabs Style */
    .folder-btn {
        padding: 8px 15px; 
        border: 1px solid #ddd; 
        background: #f9f9f9; 
        border-radius: 20px; 
        cursor: pointer; 
        font-size: 13px;
        transition: 0.3s;
        white-space: nowrap;
    }
    .folder-btn.active {
        background: #088178; 
        color: white; 
        border-color: #088178;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(8, 129, 120, 0.2);
    }

    /* 6. Mobile Responsiveness */
    @media (max-width: 800px) {
        .pro-container { justify-content: center; }
        .pro { width: 45%; min-width: unset; }
        .wishlist-container { padding: 40px 20px !important; }
    }
</style>

<script>
function filterFolder(fid) {
    // 1. Remove Active class from all buttons
    document.querySelectorAll('.folder-btn').forEach(btn => btn.classList.remove('active'));
    
    // 2. Add Active class to clicked button
    var activeBtn = document.getElementById('btn-' + fid);
    if(activeBtn) activeBtn.classList.add('active');

    // 3. Filter Items
    var items = document.getElementsByClassName('folder-item');
    for (var i = 0; i < items.length; i++) {
        // If 'all', show everything
        if (fid === 'all') {
            items[i].style.display = 'block';
        } 
        // Else check if item has the specific folder class
        else {
            if (items[i].classList.contains('folder-' + fid)) {
                items[i].style.display = 'block';
            } else {
                items[i].style.display = 'none';
            }
        }
    }
}
</script>

<?php include 'footer.php'; ?>