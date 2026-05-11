<?php
include 'db_connect.php';

if (isset($_POST['query'])) {
    $inputText = $_POST['query'];
    
    // Search for matches in Name, Brand, or Category
    $sql = "SELECT * FROM products 
            WHERE name LIKE '%$inputText%' 
            OR brand LIKE '%$inputText%' 
            LIMIT 5";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "
            <a href='sproduct.php?product_id=" . $row['product_id'] . "' class='search-item'>
                <img src='" . $row['image_main'] . "' alt=''>
                <div class='search-info'>
                    <h4>" . $row['name'] . "</h4>
                    <span>" . $row['brand'] . "</span>
                </div>
                <div class='search-price'>₹" . number_format($row['price']) . "</div>
            </a>";
        }
    } else {
        echo "<p class='no-results'>No products found.</p>";
    }
}
?>