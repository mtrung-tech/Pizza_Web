<?php
$pageTitle = "Pizzabaecker - Pizzeria";
require 'partials/head.php';
require 'partials/header.php';
?>

<main class="workbench-page">
    <section>
        <h2>Pizzab&auml;cker</h2>

        <?php if (empty($pizzas)): ?>
            <p class="empty-state">Keine Pizzen in Vorbereitung.</p>
        <?php else: ?>
            <form id="baeckerForm" action="baecker.php" method="post">
                <table>
                    <thead>
                        <tr>
                            <th>Bestellung #</th>
                            <th>Adresse</th>
                            <th>Pizza</th>
                            <th>bestellt</th>
                            <th>im Ofen</th>
                            <th>fertig</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pizzas as $pizza): ?>
                            <tr>
                                <td><strong>#<?= $pizza['ordering_id'] ?></strong></td>
                                <td class="address-cell"><?= htmlspecialchars($pizza['address']) ?></td>
                                <td><strong><?= htmlspecialchars($pizza['article_name']) ?></strong></td>
                                <td>
                                    <input type="radio"
                                           name="pizza_<?= $pizza['ordered_article_id'] ?>"
                                           value="bestellt"
                                           onclick="document.forms['baeckerForm'].submit();"
                                           <?= $pizza['status'] == 0 ? 'checked' : '' ?>>
                                </td>
                                <td>
                                    <input type="radio"
                                           name="pizza_<?= $pizza['ordered_article_id'] ?>"
                                           value="im_ofen"
                                           onclick="document.forms['baeckerForm'].submit();"
                                           <?= $pizza['status'] == 1 ? 'checked' : '' ?>>
                                </td>
                                <td>
                                    <input type="radio"
                                           name="pizza_<?= $pizza['ordered_article_id'] ?>"
                                           value="fertig"
                                           onclick="document.forms['baeckerForm'].submit();"
                                           <?= $pizza['status'] == 2 ? 'checked' : '' ?>>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
        <?php endif; ?>
    </section>
</main>

<?php require 'partials/footer.php'; ?>
