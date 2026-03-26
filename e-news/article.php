<?php
global $pdo;
include 'db_connect.php'; // ملف الاتصال بقاعدة البيانات
include 'header.php'; // الهيدر

// جلب المقال حسب ID
if (isset($_GET['article_id'])) {
    $id = intval($_GET['article_id']);

    $stmt = $pdo->prepare("SELECT * FROM articles WHERE article_id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
            <title><?php echo htmlspecialchars($row['title']); ?> - Global News Network</title>
            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
            <link rel="stylesheet" href="style.css">
        </head>
        <body>

        <div class="article-container">
            <article>
                <h1 class="article-titlee"><?php echo htmlspecialchars($row['title']); ?></h1>

                <figure class="feature-image">
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Article Image">
                </figure>

                <div class="article-content">
                    <?php echo nl2br($row['content']); ?>
                </div>
            </article>
        </div>

        </body>
        </html>
        <?php
    } else {
        echo "<p style='text-align:center;margin:50px'>المقال غير موجود.</p>";
    }
} else {
    echo "<p style='text-align:center;margin:50px'>لا يوجد معرف للمقال.</p>";
}

include 'footer.php'; // الفوتر
?>




