<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Catalog - BookStore</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
    <!-- Header Navigation -->
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="brand">
                    <div class="brand-logo">BS</div>
                    <span class="brand-name">BookStore</span>
                </div>
                <nav class="main-navigation">
                    <a href="index.html" class="nav-item">Home</a>
                    <a href="catalog.php" class="nav-item active">Catalog</a>
                    <a href="info.html" class="nav-item">About</a>
                    <a href="login.html" class="nav-item">Login</a>
                    <a href="cart.html" class="cart-indicator">
                        Cart <span id="cartCounter" class="cart-count">0</span>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Catalog Content -->
    <div class="content-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">Book Catalog</h1>
                <p class="section-subtitle">Discover thousands of books across various categories</p>
            </div>

            <!-- Filter Bar -->
            <div class="filter-section">
                <div class="filter-controls">
                    <label class="filter-label">Filter by Category:</label>
                    <select id="categoryDropdown" class="filter-select" onchange="applyFilter()">
                        <option value="all">All Categories</option>
                        <option value="cse">Computer Science</option>
                        <option value="ece">Electronics</option>
                        <option value="eee">Electrical</option>
                        <option value="civil">Civil Engineering</option>
                    </select>
                </div>
            </div>

            <?php
            require_once '../config/database.php';
            
            $selectedCategory = isset($_GET['category']) ? cleanInput($_GET['category']) : 'all';
            
            $query = "SELECT * FROM books";
            if ($selectedCategory != 'all') {
                $query .= " WHERE category = '$selectedCategory'";
            }
            $query .= " ORDER BY category, title";
            
            $resultSet = mysqli_query($db_connection, $query);
            ?>

            <!-- Books Grid -->
            <div class="grid-3">
                <?php
                if (mysqli_num_rows($resultSet) > 0) {
                    while ($book = mysqli_fetch_assoc($resultSet)) {
                        $rating = str_repeat("*", floor($book['rating']));
                        $statusClass = $book['stock'] > 0 ? 'available' : 'unavailable';
                        $statusLabel = $book['stock'] > 0 ? 'In Stock (' . $book['stock'] . ')' : 'Out of Stock';
                        ?>
                        <div class="book-item" data-category="<?php echo $book['category']; ?>">
                            <img src="<?php echo htmlspecialchars($book['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($book['title']); ?>" 
                                 class="book-cover">
                            <div class="book-details">
                                <h3 class="book-name"><?php echo htmlspecialchars($book['title']); ?></h3>
                                <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                                <p class="book-publisher"><?php echo htmlspecialchars($book['publisher']); ?></p>
                                <div class="book-rating"><?php echo $rating; ?> (<?php echo $book['rating']; ?>)</div>
                                <div class="book-cost">Rs. <?php echo number_format($book['price'], 2); ?></div>
                                <span class="stock-label <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                
                                <?php if ($book['stock'] > 0) { ?>
                                    <button class="add-cart-btn" 
                                            onclick="insertItemToCart(
                                                <?php echo $book['book_id']; ?>, 
                                                '<?php echo addslashes($book['title']); ?>', 
                                                <?php echo $book['price']; ?>, 
                                                '<?php echo addslashes($book['image_url']); ?>'
                                            )">
                                        Add to Cart
                                    </button>
                                <?php } else { ?>
                                    <button class="add-cart-btn" disabled>Out of Stock</button>
                                <?php } ?>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div style="grid-column: 1/-1; text-align: center; padding: 60px;">
                            <p style="font-size: 20px; color: #5f6368;">No books available</p>
                          </div>';
                }
                
                terminateConnection();
                ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>BookStore</h3>
                    <p>Your trusted partner for academic and professional books.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <a href="catalog.php" class="footer-link">Browse Catalog</a>
                    <a href="info.html" class="footer-link">About Us</a>
                    <a href="login.html" class="footer-link">My Account</a>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: support@bookstore.com</p>
                    <p>Phone: +91 9876543210</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Copyright 2024 BookStore. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="../scripts/main.js"></script>
    <script>
        function applyFilter() {
            const category = document.getElementById('categoryDropdown').value;
            if (category === 'all') {
                window.location.href = 'catalog.php';
            } else {
                window.location.href = 'catalog.php?category=' + category;
            }
        }
        
        // Set filter based on URL parameter
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const category = urlParams.get('category');
            if (category) {
                document.getElementById('categoryDropdown').value = category;
            }
        };
    </script>
</body>
</html>