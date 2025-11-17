<?php require_once 'head.php'; ?>
<?php require_once 'header.php'; ?>

<main>
  <section>
    <h2>Pizzabäcker</h2>
    <form action="https://echo.hofmann-thomas.de" method="post">
      <table>
        <thead>
          <tr>
            <th>Pizza</th>
            <th>bestellt</th>
            <th>im Ofen</th>
            <th>fertig</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Margherita</td>
            <td><input type="radio" name="marg" value="bestellt" checked></td>
            <td><input type="radio" name="marg" value="im_ofen"></td>
            <td><input type="radio" name="marg" value="fertig"></td>
          </tr>
          <tr>
            <td>Salami</td>
            <td><input type="radio" name="salami" value="bestellt" checked></td>
            <td><input type="radio" name="salami" value="im_ofen"></td>
            <td><input type="radio" name="salami" value="fertig"></td>
          </tr>
          <tr>
            <td>Hawaii</td>
            <td><input type="radio" name="hawaii" value="bestellt" checked></td>
            <td><input type="radio" name="hawaii" value="im_ofen"></td>
            <td><input type="radio" name="hawaii" value="fertig"></td>
          </tr>
        </tbody>
      </table>
      <p><button type="button">Aktualisieren</button></p>
    </form>
  </section>
</main>

<?php require_once 'footer.php'; ?>
