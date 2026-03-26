<?php
if (isset($pdo)) {
    $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY category_id");
    $stmt->execute();
    $header_categories = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aseel News Network</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<header>
    <div class="header-container">
        <div class="logo">
            <a href="index.php">
                <i class="fas fa-globe"></i>
                Aseel News Network
            </a>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> Home</a></li>

                <?php if (isset($header_categories)): ?>
                    <?php foreach ($header_categories as $cat): ?>
                        <li><a href="category.php?category_id=<?php echo $cat['category_id']; ?>"
                               class="<?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat['category_id']) ? 'active' : ''; ?>">
                                <?php
                                // أيقونات الأقسام
                                switch($cat['category_name']) {
                                    case 'Politics': echo '<i class="fas fa-landmark"></i>'; break;
                                    case 'Technology': echo '<i class="fas fa-microchip"></i>'; break;
                                    case 'Health': echo '<i class="fas fa-heartbeat"></i>'; break;
                                    case 'Entertainment': echo '<i class="fas fa-star"></i>'; break;
                                    default: echo '<i class="fas fa-newspaper"></i>';
                                }
                                ?>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </a></li>
                    <?php endforeach; ?>
                <?php else: ?>

                    <!-- روابط افتراضية إذا لم تكن قاعدة البيانات متاحة -->
                    <li><a href="category.php?category_id=1"><i class="fas fa-landmark"></i> Politics</a></li>
                    <li><a href="category.php?category_id=2"><i class="fas fa-microchip"></i> Technology</a></li>
                    <li><a href="category.php?category_id=3"><i class="fas fa-heartbeat"></i> Health</a></li>
                    <li><a href="category.php?category_id=4"><i class="fas fa-star"></i> Entertainment</a></li>
                <?php endif; ?>

                <li><a href="#about"><i class="fas fa-info-circle"></i> About us</a></li>
                <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>
        </nav>


    </div>
</header>

