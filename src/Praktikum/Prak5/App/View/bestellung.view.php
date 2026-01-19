<?php
$pageTitle = $pageTitle ?? 'Bestellung';
$message   = $_GET['message'] ?? null;

$title = $pageTitle;

require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/header.php';
?>
<link rel="stylesheet" href="assets/css/bestellung.css">

<main class="bestellung layout">

    <section class="speisekarte" aria-labelledby="speisekarte">
        <h2 id="speisekarte">Speisekarte</h2>

        <?php if ($message === 'error'): ?>
            <p class="message error">
                ✗ Fehler: Bitte Adresse eingeben und mindestens eine Pizza auswählen!
            </p>
        <?php endif; ?>

        <?php if (!isset($articles) || empty($articles)): ?>
            <p>Derzeit sind keine Artikel verfügbar.</p>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <article class="menu-item"
                         data-id="<?= (int)$article['article_id'] ?>"
                         data-name="<?= htmlspecialchars($article['name']) ?>"
                         data-price="<?= htmlspecialchars($article['price']) ?>">

                    <figure>
                        <?php if (!empty($article['picture'])): ?>
                            <img
                                src="assets/images/<?= htmlspecialchars($article['picture']) ?>"
                                alt="Pizza <?= htmlspecialchars($article['name']) ?>"
                                width="120"
                                height="120"
                                class="menu-item-image add-to-cart-image"
                                role="button"
                                tabindex="0"
                                title="Pizza zum Warenkorb hinzufügen"
                            />
                        <?php else: ?>
                            <div style="width: 120px; height: 120px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                No Image
                            </div>
                        <?php endif; ?>
                    </figure>

                    <h3><?= htmlspecialchars($article['name']) ?></h3>
                    <p><?= number_format((float)$article['price'], 2, ',', '.') ?> €</p>

                    <button type="button" class="add-to-cart">
                        Pizza hinzufügen
                    </button>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <section class="warenkorb" aria-labelledby="warenkorb-heading">
        <h2 id="warenkorb-heading">Warenkorb</h2>

        <form action="bestellung.php" method="post" id="order-form">
            <div class="cart-box">
                <h3>Ausgewählte Pizzen</h3>

                <ul id="cart-items"></ul>

                <p>
                    Summe:
                    <strong id="cart-total">0,00 €</strong>
                </p>
            </div>

            <div id="cart-hidden-inputs"></div>

            <fieldset>
                <legend>Lieferadresse</legend>
                <input
                    id="adresse"
                    name="adresse"
                    type="text"
                    placeholder="Ihre Adresse"
                    required
                />
            </fieldset>

            <p class="cart-buttons">
                <button type="button" id="clear-cart">Alle löschen</button>
                <button
                    type="submit"
                    id="submit-order"
                    name="bestellen"
                    value="1"
                    class="btn-submit is-disabled"
                    disabled
                >
                    Bestellen
                </button>
            </p>
        </form>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cart = [];

    const cartList = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');
    const hiddenInputs = document.getElementById('cart-hidden-inputs');
    const clearBtn = document.getElementById('clear-cart');

    const addressInput = document.getElementById('adresse');
    const submitBtn = document.getElementById('submit-order');
    const orderForm = document.getElementById('order-form');

    function updateSubmitState() {
        const hasAddress = addressInput.value.trim().length > 0;
        const hasItems = cart.length > 0;
        const enabled = hasAddress && hasItems;

        submitBtn.disabled = !enabled;
        submitBtn.classList.toggle('is-disabled', !enabled);
    }

    function renderCart() {
        cartList.innerHTML = '';
        hiddenInputs.innerHTML = '';

        let total = 0;

        cart.forEach((item, index) => {
            total += item.price;

            const li = document.createElement('li');

            const text = document.createElement('span');
            text.textContent = `${item.name} – ${item.price.toFixed(2).replace('.', ',')} €`;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.textContent = 'x';
            removeBtn.className = 'remove-from-cart';
            removeBtn.addEventListener('click', () => {
                cart.splice(index, 1);
                renderCart();
            });

            li.appendChild(text);
            li.appendChild(removeBtn);
            cartList.appendChild(li);

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'warenkorb[]';
            input.value = item.id;
            hiddenInputs.appendChild(input);
        });

        cartTotal.textContent = total.toFixed(2).replace('.', ',') + ' €';
        updateSubmitState();
    }

    document.querySelectorAll('.menu-item').forEach(article => {
        const id = parseInt(article.dataset.id, 10);
        const name = article.dataset.name;
        const price = parseFloat(article.dataset.price);

        const addButton = article.querySelector('.add-to-cart');
        const addImage  = article.querySelector('.add-to-cart-image');

        function addToCart() {
            cart.push({ id, name, price });
            renderCart();
        }

        addButton.addEventListener('click', addToCart);

        if (addImage) {
            addImage.addEventListener('click', addToCart);
            addImage.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    addToCart();
                }
            });
        }
    });

    clearBtn.addEventListener('click', () => {
        cart.length = 0;
        renderCart();
    });

    addressInput.addEventListener('input', updateSubmitState);

    orderForm.addEventListener('submit', e => {
        if (submitBtn.disabled) {
            e.preventDefault();
        }
    });

    updateSubmitState();
});
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
