<?php
$pageTitle = "Lieferstatus - Pizzeria";
require 'partials/head.php';
require 'partials/header.php';
?>
<link rel="stylesheet" href="assets/css/kunde.css">
<script src="assets/js/customer.js" defer></script>

<main>
    <section>
        <h2>Status der Bestellung</h2>
        
        <?php if (isset($_GET['message']) && $_GET['message'] === 'success'): ?>
            <p style="color: green; background-color: #d4edda; padding: 10px; border-radius: 5px; border: 1px solid #c3e6cb;">
                ✓ Ihre Bestellung wurde erfolgreich aufgegeben!
            </p>
        <?php endif; ?>
        
        <?php if (!$hasOrder): ?>
            <p style="color: #856404; background-color: #fff3cd; padding: 10px; border-radius: 5px; border: 1px solid #ffeaa7;">
                Sie haben noch keine Bestellung aufgegeben. Bitte bestellen Sie zuerst eine Pizza.
            </p>
        <?php elseif (empty($orderItems)): ?>
            <p>Keine Bestellungen vorhanden.</p>
        <?php else: ?>
            <div id="order-status">
                <?php foreach ($orderItems as $item): ?>
                    <p data-ordered-article-id="<?= $item['ordered_article_id'] ?? '' ?>">
                        <strong><?= htmlspecialchars($item['article_name'] ?? 'Unbekannt') ?></strong>: 
                        <span class="status-text"><?= htmlspecialchars($item['status_text'] ?? 'unbekannt') ?></span>
                        <em>(<?= htmlspecialchars($item['address'] ?? '') ?>)</em>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <p>
            <button type="button" onclick="location.href='bestellung.php'">Neue Bestellung</button>
        </p>
    </section>
</main>

<?php require 'partials/footer.php'; ?>
