<?php require_once 'head.php'; ?>
<?php require_once 'header.php'; ?>

<main>
<section>
    <h2>Fahrer</h2>
    <form action="https://echo.hofmann-thomas.de" method="post">

    <fieldset>
        <legend><strong>Schulz, Kasinosr. 5</strong> — 13,50 €</legend>
        <p>Margherita, Salami</p>
        <label><input type="radio" name="b1" value="fertig"> fertig</label>
        <label><input type="radio" name="b1" value="unterwegs" checked> unterwegs</label>
        <label><input type="radio" name="b1" value="geliefert"> geliefert</label>
    </fieldset>

    <fieldset>
        <legend><strong>Müller, Rheinstraße 11</strong> — 10,00 €</legend>
        <p>Salami</p>
        <label><input type="radio" name="b2" value="fertig" checked> fertig</label>
        <label><input type="radio" name="b2" value="unterwegs"> unterwegs</label>
        <label><input type="radio" name="b2" value="geliefert"> geliefert</label>
    </fieldset>

    <p><button type="submit">Status senden</button></p>
    </form>
</section>
</main>

<?php require_once 'footer.php'; ?>
