
<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3>Global News Network</h3>
            <p>Your trusted source for breaking news, in-depth analysis, and comprehensive coverage of global events.</p>
            <div class="social-icons">
                <a href="#" title="Facebook" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" title="Twitter" aria-label="Twitter">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" title="Instagram" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" title="LinkedIn" aria-label="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" title="YouTube" aria-label="YouTube">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>

        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul class="footer-links">
                <li><a href="index.php">Home</a></li>
                <?php if (isset($pdo)): ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY category_id");
                    $stmt->execute();
                    $footer_categories = $stmt->fetchAll();
                    ?>
                    <?php foreach ($footer_categories as $cat): ?>
                        <li><a href="category.php?category_id=<?php echo $cat['category_id']; ?>">
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </a></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>

        <div class="footer-section">
            <h3>More Information</h3>
            <ul class="footer-links">
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#privacy">Privacy Policy</a></li>
                <li><a href="#terms">Terms of Service</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Aseel News Network. All rights reserved.</p>
    </div>
</footer>