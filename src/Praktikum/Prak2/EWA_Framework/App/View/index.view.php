<?php
$pageTitle = "Home - Pizzeria";
require 'partials/head.php';
require 'partials/header.php';
?>

<main class="index">
    <h1><?= htmlspecialchars($title) ?></h1>
    
    <nav>
        <ul>
            <?php foreach ($pages as $page): ?>
                <li>
                    <a href="<?= htmlspecialchars($page['url']) ?>">
                        <strong><?= htmlspecialchars($page['name']) ?></strong>
                    </a>
                    <p><?= htmlspecialchars($page['description']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</main>

<?php require 'partials/footer.php'; ?>