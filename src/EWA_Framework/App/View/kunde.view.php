<?php
$pageTitle = "Lieferstatus - Pizzeria";
require 'partials/head.php';
require 'partials/header.php';
?>

<main>
    <section>
        <h2>Status der Bestellung</h2>
        
        <?php if (isset($_GET['message']) && $_GET['message'] === 'success'): ?>
            <p style="color: green; background-color: #d4edda; padding: 10px; border-radius: 5px; border: 1px solid #c3e6cb;">
                ✓ Ihre Bestellung wurde erfolgreich aufgegeben!
            </p>
        <?php endif; ?>
        
        <p><em>Hinweis: Aktuell werden alle bestellten Pizzen angezeigt. Die Einschränkung auf den jeweiligen Kunden erfolgt in der nächsten Übung durch Sessions.</em></p>
        
        <?php if (empty($orderItems)): ?>
            <p>Keine Bestellungen vorhanden.</p>
        <?php else: ?>
            <?php foreach ($orderItems as $item): ?>
                <p>
                    <strong><?= htmlspecialchars($item['article_name']) ?></strong>: 
                    <?= htmlspecialchars($item['status_text']) ?>
                    <em>(<?= htmlspecialchars($item['address']) ?>)</em>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <p>
            <button type="button" onclick="location.href='bestellung.php'">Neue Bestellung</button>
        </p>
    </section>
</main>

<?php require 'partials/footer.php'; ?>
