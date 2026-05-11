<?php 
include 'db_connect.php';
include 'header.php';

// Get the type (help, privacy, etc.) from the URL
$slug = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : 'help';

// Fetch the dynamic content set by the Admin
$sql = "SELECT * FROM pages WHERE slug = '$slug'";
$result = $conn->query($sql);
$page = $result->fetch_assoc();
?>

<section id="page-header" class="about-header">
    <h2>#<?php echo $page ? htmlspecialchars($page['slug']) : 'info'; ?></h2>
    <p><?php echo $page ? htmlspecialchars($page['title']) : 'Information Page'; ?></p>
</section>

<section id="page-details" class="section-p1" style="padding: 40px 80px; line-height: 1.8; color: #465b52;">
    <?php if($page): ?>
        <h1 style="margin-bottom: 25px; color: #222;"><?php echo htmlspecialchars($page['title']); ?></h1>
        <div class="content-box">
            <?php echo $page['content']; // Renders HTML content written by Admin ?>
        </div>
    <?php else: ?>
        <h2>Page Not Found</h2>
        <p>The requested information is currently unavailable.</p>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>