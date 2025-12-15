<?php
$pageTitle = "Speisekarte - Pizzeria";
require 'partials/head.php';
require 'partials/header.php';
?>

<main class="bestellung">
    <?php if (isset($_GET['message']) && $_GET['message'] === 'error'): ?>
        <p style="color: red; background-color: #f8d7da; padding: 10px; border-radius: 5px; border: 1px solid #f5c6cb; margin-bottom: 20px;">
            ✗ Fehler: Bitte Adresse eingeben und mindestens eine Pizza auswählen!
        </p>
    <?php endif; ?>
    
    <section aria-labelledby="speisekarte">
        <h2 id="speisekarte">Speisekarte</h2>
        
        <?php 
        $imageMap = [
            'Margherita' => 'Pizzas_m.jpg',
            'Salami' => 'Pizzas_s.jpg',
            'Hawaii' => 'Pizzas_h.jpg',
            'Vegetaria' => 'Pizzas_v.jpg'
        ];
        
        foreach ($pizzas as $pizza): 
            $imageName = $imageMap[$pizza['name']] ?? 'pizza.png';
        ?>
        <article>
            <figure>
                <img src="assets/images/<?= htmlspecialchars($imageName) ?>" 
                     alt="Pizza <?= htmlspecialchars($pizza['name']) ?>" 
                     width="120" height="120" />
            </figure>
            <h3><?= htmlspecialchars($pizza['name']) ?></h3>
            <p><?= number_format($pizza['price'], 2, ',', '.') ?> €</p>
        </article>
        <?php endforeach; ?>
    </section>

    <section aria-labelledby="warenkorb">
        <h2 id="warenkorb-heading">Warenkorb</h2>

        <form action="bestellung.php" method="post">
            <p><em>Hinweis: Halten Sie Strg (Windows) oder Cmd (Mac) gedrückt, um mehrere Pizzas auszuwählen.</em></p>
            
            <select id="warenkorb" name="warenkorb[]" multiple class="warenkorb" size="5" required>
                <?php foreach ($pizzas as $pizza): ?>
                <option value="<?= $pizza['article_id'] ?>">
                    <?= htmlspecialchars($pizza['name']) ?> - <?= number_format($pizza['price'], 2, ',', '.') ?> €
                </option>
                <?php endforeach; ?>
            </select>

            <fieldset>
                <legend>Lieferadresse</legend>
                <input id="adresse" name="adresse" type="text" placeholder="Ihre Adresse" required />
            </fieldset>

            <p>
                <button type="reset" name="reset_all">Alle Löschen</button>
                <button type="submit" name="bestellen" value="1">Bestellen</button>
            </p>
        </form>
    </section>
</main>

<?php require 'partials/footer.php'; ?>

