<?php
require_once 'head.php';
require_once 'header.php';
?>
<main class="Bestellung">

<section aria-labelledby="speisekarte">
    <h2 id="speisekarte">Speisekarte</h2>


    <article>
        <figure>
            <img src="Images/Pizzas_m.jpg" alt="Pizza Margherita" width="120" height="120" />
        </figure>
        <h3>Margherita</h3>
        <p>8,57 €</p>
    </article>

    <article>
        <figure>
            <img src="Images/Pizzas_v.jpg" alt="Pizza Vegetaria" width="120" height="120" />
        </figure>
        <h3>Vegetaria</h3>
        <p>10,35 €</p>
    </article>

    <article>
        <figure>
            <img src="Images/Pizzas_s.jpg" alt="Pizza Salami" width="120" height="120" />
        </figure>
        <h3>Salami</h3>
        <p>12,50 €</p>
    </article>

    <article>
        <figure>
            <img src="Images/Pizzas_h.jpg" alt="Pizza Hawaii" width="120" height="120" />
        </figure>
        <h3>Hawaii</h3>
        <p>11,99 €</p>
    </article>
</section>



<section aria-labelledby="warenkorb">
    <h2 id="warenkorb">Warenkorb</h2>

    <form action="https://echo.hofmann-thomas.de" method="post">

        <select id="warenkorb" name="warenkorb[]" multiple class="warenkorb">
            <option>Salami</option>
            <option>Hawaii</option>
            <option>Margherita</option>
        </select>

        <p><strong>32,55 €</strong></p>

        <fieldset>
            <legend>Lieferadresse</legend>
            <input id="adresse" name="adresse" type="text" placeholder="Ihre Adresse" required />
        </fieldset>

        <p>
            <button type="reset" name="reset_all" value="1">Alle Löschen</button>
            <button type="reset" name="remove_selected" value="1">Auswahl Löschen</button>
            <button type="submit" name="bestellen" value="1">Bestellen</button>
        </p>

    </form>
</section>


</main>

<?php require_once __DIR__ . '/footer.php'; ?>

</body>
</html>