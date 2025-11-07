<?php require_once 'head.php'; ?>
<?php require_once 'header.php'; ?>

<main>
  <section>
    <h2>Pizzabäcker</h2>
    <form action="https://echo.hofmann-thomas.de" method="post">
      <table cellpadding="6" cellspacing="0">
        <thead style="background-color: #ddd;">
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
            <td><input type="radio" name="marg" checked/></td>
            <td><input type="radio" name="marg" /></td>
            <td><input type="radio" name="marg" /></td>
          </tr>
          <tr>
            <td>Salami</td>
            <td><input type="radio" name="salami" checked/></td>
            <td><input type="radio" name="salami" /></td>
            <td><input type="radio" name="salami" /></td>
          </tr>
          <tr>
            <td>Hawaii</td>
            <td><input type="radio" name="hawaii" checked/></td>
            <td><input type="radio" name="hawaii" /></td>
            <td><input type="radio" name="hawaii" /></td>
          </tr>
        </tbody>
      </table>
      <p><button type="button">Aktualisieren</button></p>
    </form>
  </section>
</main>

<?php require_once 'footer.php'; ?>
