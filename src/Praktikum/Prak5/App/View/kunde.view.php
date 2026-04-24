<?php
$pageTitle = "Lieferstatus - Pizzeria";
require 'partials/head.php';
require 'partials/header.php';
?>
<link rel="stylesheet" href="assets/css/kunde.css">
<script src="assets/js/customer.js" defer></script>

<main class="kunde-main">
    <section>
        <h2>Status der Bestellung</h2>

        <?php if (isset($_GET['message']) && $_GET['message'] === 'success'): ?>
            <p class="message success">
                Ihre Bestellung wurde erfolgreich aufgegeben!
            </p>
        <?php endif; ?>

        <?php if (!$hasOrder): ?>
            <p class="message warning">
                Sie haben noch keine Bestellung aufgegeben. Bitte bestellen Sie zuerst eine Pizza.
            </p>
        <?php elseif (empty($orderItems)): ?>
            <p class="empty-state">Keine Bestellungen vorhanden.</p>
        <?php else: ?>
            <div id="order-status">
                <?php foreach ($orderItems as $item): ?>
                    <p data-ordered-article-id="<?= $item['ordered_article_id'] ?? '' ?>">
                        <strong><?= htmlspecialchars($item['article_name'] ?? 'Unbekannt') ?></strong>
                        <span class="status-text"><?= htmlspecialchars($item['status_text'] ?? 'unbekannt') ?></span>
                        <em>(<?= htmlspecialchars($item['address'] ?? '') ?>)</em>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <p class="kunde-actions">
            <button type="button" onclick="location.href='bestellung.php'">Neue Bestellung</button>
        </p>
    </section>
</main>

<?php require 'partials/footer.php'; ?>
