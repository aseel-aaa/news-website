<?php
global $pdo;
include 'db_connect.php';
?>

<?php include 'header.php'; ?>

<main class="container">
    <!-- قسم الأخبار الرئيسية -->
    <section class="hero-section">
        <h1 class="main-title">Latest News</h1>

        <?php
        // جلب أحدث الأخبار
        $stmt = $pdo->prepare("SELECT a.*, c.category_name 
                              FROM articles a 
                              LEFT JOIN categories c ON a.category_id = c.category_id 
                              ORDER BY published_date DESC 
                              LIMIT 7");
        $stmt->execute();
        $latest_articles = $stmt->fetchAll();
        ?>

        <div class="news-grid">
            <?php foreach ($latest_articles as $index => $article): ?>
                <article class="news-card <?php echo $index === 0 ? 'featured' : ''; ?>">
                    <div class="news-image">
                        <img src="<?php echo htmlspecialchars($article['image_url']); ?>"
                             alt="<?php echo htmlspecialchars($article['title']); ?>">
                        <div class="category-badge">
                            <?php echo htmlspecialchars($article['category_name']); ?>
                        </div>
                    </div>

                    <div class="news-content">
                        <h3 class="news-title">
                            <a href="article.php?article_id=<?php echo $article['article_id']; ?>">
                                <?php echo htmlspecialchars($article['title']); ?>
                            </a>
                        </h3>

                        <p class="news-excerpt">
                            <?php echo mb_substr(strip_tags($article['content']), 0, 120) . '...'; ?>
                        </p>

                        <div class="news-meta">
                            <span class="news-date">
                                <i class="fas fa-calendar"></i>
                                <?php echo date('Y-m-d', strtotime($article['published_date'])); ?>
                            </span>
                            <a href="article.php?article_id=<?php echo $article['article_id']; ?>" class="read-more">
                                read more <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

</body>
    </html>
