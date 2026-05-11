<?php include 'admin_header.php'; 
$msg = "";
if(isset($_POST['update_page'])) {
    $slug = $_POST['page_slug'];
    $content = $conn->real_escape_string($_POST['page_content']);
    $title = $conn->real_escape_string($_POST['page_title']);
    $conn->query("UPDATE pages SET content='$content', title='$title' WHERE slug='$slug'");
    $msg = "✅ Content Updated Successfully";
}
?>

<div class="container-fluid">
    <h2 class="fw-bold mb-4">Website Content Management</h2>
    <?php if($msg) echo "<div class='alert alert-success'>$msg</div>"; ?>
    
    <div class="card p-4 border-0 shadow-sm" style="max-width: 900px;">
        <form method="POST">
            <div class="mb-4">
                <label class="fw-bold mb-2">Select Page Section:</label>
                <select name="page_slug" class="form-select py-2" onchange="window.location.href='manage_pages.php?edit=' + this.value">
                    <option value="">-- Choose Section --</option>
                    <?php 
                    $pages = $conn->query("SELECT slug, title FROM pages");
                    while($p = $pages->fetch_assoc()): ?>
                        <option value="<?php echo $p['slug']; ?>" <?php echo (isset($_GET['edit']) && $_GET['edit'] == $p['slug']) ? 'selected' : ''; ?>><?php echo $p['title']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <?php if(isset($_GET['edit'])): 
                $edit_slug = $_GET['edit'];
                $data = $conn->query("SELECT * FROM pages WHERE slug='$edit_slug'")->fetch_assoc();
            ?>
                <div class="mb-3"><label class="fw-bold">Display Title</label><input type="text" name="page_title" value="<?php echo $data['title']; ?>" class="form-control" required></div>
                <div class="mb-4">
                    <label class="fw-bold">Page Content</label>
                    <textarea name="page_content" rows="20" class="form-control" style="resize: none; font-family: monospace;"><?php echo htmlspecialchars($data['content']); ?></textarea>
                </div>
                <button type="submit" name="update_page" class="btn btn-primary px-5 py-2">Update Live Page</button>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php include 'admin_footer.php'; ?>