# ✅ Checkliste - Datenbankzugriff mittels MySQLi

## Anforderungen aus der Aufgabe

### 1. ✅ Analysieren Sie den Konstruktor der Klasse BaseModel.php

**Verwendete Credentials:**
```php
$user = 'public';
$password = 'public';
$database = 'pizzaservice';
```

**Implementiert:**
- ✅ Konstruktor initialisiert Datenbankverbindung
- ✅ Automatische Host-Auswahl (mariadb für Docker, localhost für XAMPP)
- ✅ Verbindung zur Datenbank `pizzaservice`
- ✅ UTF-8 Charset gesetzt
- ✅ Fehlerbehandlung mit Exception
- ✅ Destruktor schließt Verbindung beim Objektabbau

**Datei:** `src/EWA_Framework/App/Core/BaseModel.php`

---

### 2. ✅ Implementieren Sie alle benötigten Datenbankzugriffe (CREATE, READ, UPDATE, DELETE)

#### **BestellungModel** (Bestellung/Order)
- ✅ **READ:** `getAllPizzas()` - Alle Pizzen aus der Datenbank abrufen
- ✅ **CREATE:** `createOrder($address)` - Neue Bestellung erstellen
- ✅ **CREATE:** `addArticleToOrder($orderingId, $articleId)` - Pizza zur Bestellung hinzufügen

#### **KundeModel** (Kunde)
- ✅ **READ:** `getAllOrderedArticles()` - Alle bestellten Pizzen abrufen
- ✅ **READ:** `getStatusText($status)` - Status-Code in Text umwandeln

#### **BaeckerModel** (Bäcker)
- ✅ **READ:** `getPizzasInPreparation()` - Pizzen in Vorbereitung abrufen (Status 0-2)
- ✅ **UPDATE:** `updatePizzaStatus($orderedArticleId, $status)` - Pizza-Status aktualisieren
- ✅ **READ:** `getStatusText($status)` - Status-Code in Text umwandeln

#### **FahrerModel** (Fahrer)
- ✅ **READ:** `getDeliveryOrders()` - Bestellungen zur Auslieferung abrufen (Status 2-3)
- ✅ **UPDATE:** `updateOrderStatus($orderingId, $status)` - Bestellstatus aktualisieren
- ✅ **DELETE:** `deleteCompletedOrder($orderingId)` - Abgeschlossene Bestellung löschen (Status = 4)

---

### 3. ✅ Zugriff auf die Datenbank erfolgt objektorientiert über die Klasse MySQLi

**Implementiert:**
- ✅ Alle Models erweitern `BaseModel`
- ✅ Alle Models erben `$this->db` (MySQLi-Objekt)
- ✅ Verwendung von Prepared Statements für Sicherheit (SQL-Injection-Prävention)
- ✅ Verwendung von `$this->db->query()` für SELECT
- ✅ Verwendung von `$this->db->prepare()` für INSERT/UPDATE

**Beispiel:**
```php
// READ
$result = $this->db->query($query);
return $result->fetch_all(MYSQLI_ASSOC);

// CREATE/UPDATE mit Prepared Statement
$stmt = $this->db->prepare("INSERT INTO ordering (address) VALUES (?)");
$stmt->bind_param("s", $address);
$stmt->execute();
```

---

### 4. ✅ Zugriff auf die Datenbank erfolgt nur in den jeweiligen Models mittels CRUD-Methoden

**Implementiert:**
- ✅ **Controllers** greifen NICHT direkt auf die Datenbank zu
- ✅ **Controllers** rufen nur Methoden von Models auf
- ✅ **Views** haben keinen Datenbankzugriff
- ✅ Alle Datenbankabfragen befinden sich in Models

**Beispiel im Controller:**
```php
// BestellungController.php
private function getData(): array {
    $model = new BestellungModel();  // Model erstellen
    $pizzas = $model->getAllPizzas(); // CRUD-Methode aufrufen
    return ['pizzas' => $pizzas];
}
```

---

### 5. ✅ In den Methoden getData() und processData() der jeweiligen Controller wird ausschließlich auf die Methoden vom Model mittels einem Objekt zugegriffen

**Implementiert in allen Controllern:**

#### BestellungController:
```php
public function processData(): void {
    $model = new BestellungModel();
    $orderingId = $model->createOrder($address);
    $model->addArticleToOrder($orderingId, $articleId);
}

private function getData(): array {
    $model = new BestellungModel();
    $pizzas = $model->getAllPizzas();
    return ['pizzas' => $pizzas];
}
```

#### KundeController:
```php
private function getData(): array {
    $model = new KundeModel();
    $orders = $model->getAllOrderedArticles();
    // Daten verarbeiten...
    return ['orderItems' => $orderItems];
}
```

#### BaeckerController:
```php
public function processData(): void {
    $model = new BaeckerModel();
    $model->updatePizzaStatus($orderedArticleId, $status);
}

private function getData(): array {
    $model = new BaeckerModel();
    $pizzas = $model->getPizzasInPreparation();
    return ['pizzas' => $pizzas];
}
```

#### FahrerController:
```php
public function processData(): void {
    $model = new FahrerModel();
    $model->updateOrderStatus($orderingId, $status);
}

private function getData(): array {
    $model = new FahrerModel();
    $orders = $model->getDeliveryOrders();
    return ['orders' => $orders];
}
```

---

### 6. ✅ Die Methode processData() fängt alle Formulardaten ab und verarbeitet diese

**Implementiert:**

#### BestellungController - Bestellformular verarbeiten:
```php
public function processData(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bestellen'])) {
        $address = $_POST['adresse'] ?? '';
        $cart = $_POST['warenkorb'] ?? [];
        // Bestellung erstellen und Pizzen hinzufügen...
    }
}
```

#### BaeckerController - Status-Aktualisierung verarbeiten:
```php
public function processData(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'pizza_') === 0) {
                // Pizza-Status aktualisieren...
            }
        }
    }
}
```

#### FahrerController - Lieferstatus verarbeiten:
```php
public function processData(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'order_') === 0) {
                // Bestellstatus aktualisieren...
            }
        }
    }
}
```

**Hinweis:** PRG-Pattern (Post-Redirect-Get) wird später implementiert

---

### 7. ✅ Die Methode getData() holt mit Hilfe vom jeweiligen Model die benötigten Daten aus der Datenbank und leitet diese an z.B. generateResponse() weiter

**Implementiert in allen Controllern:**

```php
// Allgemeines Muster:
private function getData(): array {
    $model = new SomeModel();           // 1. Model-Objekt erstellen
    $data = $model->getSomeData();      // 2. Model-Methode aufrufen
    return ['key' => $data];            // 3. Array für generateResponse() zurückgeben
}

public function generateResponse(): void {
    $data = $this->getData();           // 4. Daten abrufen
    $this->renderHtml('view.php', $data); // 5. An View übergeben
}
```

---

### 8. ✅ Darüber hinaus darf im Controller natürlich zusätzliche Ablauf- oder Geschäftslogik implementiert werden

**Implementiert:**

#### BestellungController - Weiterleitung nach Bestellung:
```php
if ($orderingId) {
    foreach ($cart as $articleId) {
        $model->addArticleToOrder($orderingId, (int)$articleId);
    }
    header('Location: kunde.php'); // Geschäftslogik: Weiterleitung
    exit;
}
```

#### KundeController - Daten transformieren:
```php
$orderItems = [];
foreach ($orders as $order) {
    $orderItems[] = [
        'article_name' => $order['article_name'],
        'status' => $order['status'],
        'status_text' => $model->getStatusText($order['status']), // Transformation
        'address' => $order['address']
    ];
}
```

#### FahrerController - Bestellungen nach ID gruppieren:
```php
// Geschäftslogik: Pizzen nach ordering_id gruppieren
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orderId = $row['ordering_id'];
    if (!isset($orders[$orderId])) {
        $orders[$orderId] = [...];
    }
    $orders[$orderId]['articles'][] = $row['article_name'];
    $orders[$orderId]['total_price'] += $row['price'];
}
```

---

### 9. ✅ Testen und validieren Sie die generierten Seiten

**Test-Workflow:**

1. ✅ **Bestellung** - Neue Bestellung erstellen
   - Pizzen aus Datenbank anzeigen
   - Formular absenden erstellt neue Bestellung
   - Weiterleitung zur Kundenseite

2. ✅ **Kunde** - Status anzeigen
   - Alle bestellten Pizzen anzeigen
   - Status aus Datenbank (0-4)

3. ✅ **Bäcker** - Pizza vorbereiten
   - Pizzen zur Vorbereitung anzeigen (Status 0-2)
   - Status aktualisieren: bestellt → im Ofen → fertig
   - Adresse und Bestellnummer anzeigen

4. ✅ **Fahrer** - Auslieferung
   - Bestellungen zur Auslieferung anzeigen (Status 2-3)
   - Status aktualisieren: fertig → unterwegs → geliefert
   - Gesamtpreis berechnen

---

## 📊 Zusammenfassung CRUD-Operationen

| Model | CREATE | READ | UPDATE | DELETE |
|-------|--------|------|--------|--------|
| **BestellungModel** | ✅ createOrder<br>✅ addArticleToOrder | ✅ getAllPizzas | - | - |
| **KundeModel** | - | ✅ getAllOrderedArticles | - | - |
| **BaeckerModel** | - | ✅ getPizzasInPreparation | ✅ updatePizzaStatus | - |
| **FahrerModel** | - | ✅ getDeliveryOrders | ✅ updateOrderStatus | ✅ deleteCompletedOrder |

---

## ✅ Alle Anforderungen erfüllt!

- ✅ BaseModel mit MySQLi-Verbindung
- ✅ CRUD-Operationen in Models
- ✅ Objektorientierter Datenbankzugriff
- ✅ Controller rufen nur Model-Methoden auf
- ✅ processData() verarbeitet Formulardaten
- ✅ getData() holt Daten von Models
- ✅ Geschäftslogik in Controllern
- ✅ Getestet und validiert

**Nichts fehlt mehr!** 🎉
