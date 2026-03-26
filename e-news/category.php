<?php
include 'db_connect.php';

if (!isset($_GET['category_id']) || !is_numeric($_GET['category_id'])) {
    header("Location: index.php");
    exit();
}

$category_id = (int)$_GET['category_id'];

// جلب معلومات القسم
global $pdo ;
$stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch();

if (!$category) {
    header("Location: index.php");
    exit();
}

// جلب المقالات في هذا القسم
$stmt = $pdo->prepare("SELECT * FROM articles WHERE category_id = ? ORDER BY published_date DESC");
$stmt->execute([$category_id]);
$articles = $stmt->fetchAll();
?>

<?php include 'header.php'; ?>

<main class="container">
    <div class="category-header">
        <h1 class="category-title">
            <?php
            // أيقونة القسم
            switch($category['category_name']) {
                case 'Politics': echo '<i class="fas fa-landmark"></i>'; break;
                case 'Technology': echo '<i class="fas fa-microchip"></i>'; break;
                case 'Health': echo '<i class="fas fa-heartbeat"></i>'; break;
                case 'Entertainment': echo '<i class="fas fa-star"></i>'; break;
                default: echo '<i class="fas fa-newspaper"></i>';
            }
            ?>
            <?php echo htmlspecialchars($category['category_name']); ?>
        </h1>

    </div>

    <div class="category-articles">
        <?php if ($articles): ?>
            <?php foreach ($articles as $article): ?>
                <div class="article-card">
                    <div class="article-image">
                        <?php if (!empty($article['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($article['image_url']); ?>"
                                 alt="<?php echo htmlspecialchars($article['title']); ?>"
                                 class="article-thumbnail">
                        <?php else: ?>
                            <div class="no-image">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="article-content">
                        <h3 class="article-title">
                            <a href="article.php?article_id=<?php echo $article['article_id']; ?>">
                                <?php echo htmlspecialchars($article['title']); ?>
                            </a>
                        </h3>

                        <p class="article-excerpt">
                            <?php echo mb_substr(strip_tags($article['content']), 0, 150) . '...'; ?>
                        </p>

                        <div class="article-meta">
                            <span class="article-date">
                                <i class="fas fa-calendar"></i>
                                <?php echo date('Y-m-d H:i', strtotime($article['published_date'])); ?>
                            </span>
                            <a href="article.php?article_id=<?php echo $article['article_id']; ?>" class="read-more">
                                read more <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-articles">
                <i class="fas fa-newspaper"></i>
                <h3>No Articles</h3>
                <p>Follow us to keep you updated</p>
                <a href="index.php" class="back-home">Back Home</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>