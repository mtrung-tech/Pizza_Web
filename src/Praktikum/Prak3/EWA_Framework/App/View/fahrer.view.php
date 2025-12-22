<?php
$pageTitle = "Fahrer - Pizzeria";
require 'partials/head.php';
require 'partials/header.php';
?>

<main>
    <section>
        <h2>Fahrer</h2>
        
        <?php if (empty($orders)): ?>
            <p>Keine Bestellungen zur Auslieferung vorhanden.</p>
        <?php else: ?>
            <form id="fahrerForm" action="fahrer.php" method="post">
                <?php foreach ($orders as $order): ?>
                    <fieldset>
                        <legend>
                            <strong><?= htmlspecialchars($order['address']) ?></strong> 
                            — <?= number_format($order['total_price'], 2, ',', '.') ?> €
                        </legend>
                        <p><?= htmlspecialchars(implode(', ', $order['articles'])) ?></p>
                        
                        <label>
                            <input type="radio" 
                                   name="order_<?= $order['ordering_id'] ?>" 
                                   value="fertig" 
                                   onclick="document.forms['fahrerForm'].submit();"
                                   <?= $order['status'] == 2 ? 'checked' : '' ?>> fertig
                        </label>
                        <label>
                            <input type="radio" 
                                   name="order_<?= $order['ordering_id'] ?>" 
                                   value="unterwegs" 
                                   onclick="document.forms['fahrerForm'].submit();"
                                   <?= $order['status'] == 3 ? 'checked' : '' ?>> unterwegs
                        </label>
                        <label>
                            <input type="radio" 
                                   name="order_<?= $order['ordering_id'] ?>" 
                                   value="geliefert" 
                                   onclick="document.forms['fahrerForm'].submit();"
                                   <?= $order['status'] == 4 ? 'checked' : '' ?>> geliefert
                        </label>
                        
                        <?php if ($order['status'] == 4): ?>
                            <button type="submit" 
                                    name="delete_order" 
                                    value="<?= $order['ordering_id'] ?>"
                                    onclick="return confirm('Bestellung wirklich löschen?')"
                                    style="background-color: #d32f2f; margin-left: 10px;">
                                Löschen
                            </button>
                        <?php endif; ?>
                    </fieldset>
                <?php endforeach; ?>
            </form>
        <?php endif; ?>
    </section>
</main>

<?php require 'partials/footer.php'; ?>
