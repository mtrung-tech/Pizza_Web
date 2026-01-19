# Praktikum 2 - Vollständige Dokumentation

## Übersicht

Dieses Dokument enthält alle Informationen zu Praktikum 2:
- Session Management
- Sicherheit (SQL-Injection & XSS)
- Status API (JSON)

---

# 1. Session Management

## Implementierung

### BestellungController.php
```php
// Nach erfolgreicher Bestellung: ordering_id in Session speichern
if ($orderingId) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['ordering_id'] = $orderingId;
    header('Location: kunde.php?message=success');
    exit;
}
```

### KundeController.php
```php
public function processData(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

private function getData(): array
{
    $model = new KundeModel();
    
    if (!isset($_SESSION['ordering_id'])) {
        return ['orderItems' => [], 'hasOrder' => false];
    }
    
    $orderingId = $_SESSION['ordering_id'];
    $orders = $model->getOrderedArticlesByOrderId($orderingId);
    // ...
}
```

### KundeModel.php
```php
// Neue Methode: Filtert nach ordering_id
public function getOrderedArticlesByOrderId(int $orderingId): array
{
    $query = "
        SELECT o.ordering_id, o.address, a.name as article_name, oa.status
        FROM ordering o
        JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
        JOIN article a ON oa.article_id = a.article_id
        WHERE o.ordering_id = ?
        ORDER BY a.name
    ";
    
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $orderingId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
```

## Testen
1. Bestelle Pizzen auf `bestellung.php`
2. Öffne `kunde.php` → Nur deine Pizzen werden angezeigt
3. Bestelle erneut → Alte Bestellung wird ersetzt
4. Neuer Browser → Warnung "Keine Bestellung"

---

# 2. Sicherheit

## SQL-Injection Prävention

### Prepared Statements (alle Models)

**BestellungModel.php:**
```php
public function createOrder(string $address): int|false
{
    $stmt = $this->db->prepare("INSERT INTO ordering (address) VALUES (?)");
    $stmt->bind_param("s", $address);
    return $stmt->execute() ? $this->db->insert_id : false;
}
```

**KundeModel.php:**
```php
public function getOrderedArticlesByOrderId(int $orderingId): array
{
    $stmt = $this->db->prepare("SELECT ... WHERE o.ordering_id = ?");
    $stmt->bind_param("i", $orderingId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
```

### Input Validation (alle Controllers)

**BestellungController.php:**
```php
// Validate address
$address = trim($_POST['adresse'] ?? '');
if (empty($address) || strlen($address) > 200) {
    header('Location: bestellung.php?message=error');
    exit;
}

// Sanitize cart items
$sanitizedCart = [];
foreach ($cart as $articleId) {
    $id = filter_var($articleId, FILTER_VALIDATE_INT);
    if ($id !== false && $id > 0) {
        $sanitizedCart[] = $id;
    }
}
```

**BaeckerController.php:**
```php
$orderedArticleId = filter_var(
    str_replace('pizza_', '', $key), 
    FILTER_VALIDATE_INT
);

if ($orderedArticleId === false || $orderedArticleId <= 0) {
    continue;
}

$status = match($value) {
    'bestellt' => 0,
    'im_ofen' => 1,
    'fertig' => 2,
    default => null
};
```

## XSS Prävention

### htmlspecialchars() in allen Views

**bestellung.view.php:**
```php
<h3><?= htmlspecialchars($pizza['name']) ?></h3>
<img src="assets/images/<?= htmlspecialchars($imageName) ?>" />
```

**kunde.view.php:**
```php
<strong><?= htmlspecialchars($item['article_name']) ?></strong>: 
<?= htmlspecialchars($item['status_text']) ?>
<em>(<?= htmlspecialchars($item['address']) ?>)</em>
```

**baecker.view.php:**
```php
<td><?= htmlspecialchars($pizza['address']) ?></td>
<td><strong><?= htmlspecialchars($pizza['article_name']) ?></strong></td>
```

**fahrer.view.php:**
```php
<strong><?= htmlspecialchars($order['address']) ?></strong>
<p><?= htmlspecialchars(implode(', ', $order['articles'])) ?></p>
```

## Sicherheitstest

### Test mit `<h1>T"s't</h1>`

1. **Eingabe:** Adresse = `<h1>T"s't</h1>`
2. **Datenbank:** Gespeichert als `<h1>T"s't</h1>` (exakt)
3. **Browser:** Angezeigt als Text `<h1>T"s't</h1>` (nicht als HTML)
4. **Alle Seiten:** kunde.php, baecker.php, fahrer.php zeigen Text

✅ **Ergebnis:** Keine XSS-Ausführung, String wird sicher angezeigt

---

# 3. Status API (JSON)

## Implementierung

### statusApi.php (Entry Point)
```php
<?php
require_once 'App/Controller/StatusApiController.php';

$controller = new StatusApiController();
$controller->handleRequest();
```

### StatusApiController.php
```php
class StatusApiController extends BaseController
{
    public function processData(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function getData(): array
    {
        $model = new KundeModel();
        
        if (!isset($_SESSION['ordering_id'])) {
            return [
                'success' => false,
                'message' => 'Keine Bestellung gefunden...',
                'orderItems' => []
            ];
        }
        
        $orderingId = $_SESSION['ordering_id'];
        $orders = $model->getOrderedArticlesByOrderId($orderingId);
        
        $orderItems = [];
        foreach ($orders as $order) {
            $orderItems[] = [
                'article_name' => $order['article_name'],
                'status' => (int)$order['status'],
                'status_text' => $model->getStatusText($order['status']),
                'address' => $order['address'],
                'ordering_id' => (int)$order['ordering_id'],
                'ordered_article_id' => (int)$order['ordered_article_id']
            ];
        }
        
        return [
            'success' => true,
            'ordering_id' => $orderingId,
            'orderItems' => $orderItems,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    public function generateResponse(): void
    {
        $data = $this->getData();
        $this->renderJson($data);  // JSON statt HTML
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}
```

## API Response

### Erfolg (mit Bestellung)
```json
{
    "success": true,
    "ordering_id": 5,
    "orderItems": [
        {
            "article_name": "Margherita",
            "status": 0,
            "status_text": "bestellt",
            "address": "Teststraße 123",
            "ordering_id": 5,
            "ordered_article_id": 12
        }
    ],
    "timestamp": "2024-12-02 15:30:45"
}
```

### Fehler (ohne Bestellung)
```json
{
    "success": false,
    "message": "Keine Bestellung gefunden. Bitte bestellen Sie zuerst eine Pizza.",
    "orderItems": []
}
```

## API Testen

### Browser
```
1. Bestelle Pizza: http://localhost/EWA_Framework/bestellung.php
2. Rufe API auf: http://localhost/EWA_Framework/statusApi.php
3. JSON wird angezeigt
```

### JavaScript
```javascript
fetch('statusApi.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Pizzen:', data.orderItems.length);
            data.orderItems.forEach(item => {
                console.log(`${item.article_name}: ${item.status_text}`);
            });
        }
    });
```

### Auto-Refresh (für nächste Übung)
```javascript
setInterval(function() {
    fetch('statusApi.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatusDisplay(data.orderItems);
            }
        });
}, 5000);  // Alle 5 Sekunden
```

---

# Vergleich: kunde.php vs statusApi.php

| Feature | kunde.php | statusApi.php |
|---------|-----------|---------------|
| **Output** | HTML | JSON |
| **Methode** | renderHtml() | renderJson() |
| **Content-Type** | text/html | application/json |
| **Größe** | ~5 KB | ~300 Bytes |
| **Verwendung** | Browser | JavaScript/AJAX |
| **Reload** | Komplette Seite | Nur Daten |

---

# Zusammenfassung

## ✅ Session Management
- [x] ordering_id wird in Session gespeichert
- [x] Kunde sieht nur eigene Pizzen
- [x] Neue Bestellung ersetzt alte Session
- [x] Warnung wenn keine Bestellung

## ✅ Sicherheit
- [x] SQL-Injection: Prepared Statements in allen Models
- [x] SQL-Injection: Input Validation in allen Controllers
- [x] XSS: htmlspecialchars() in allen Views
- [x] Test mit `<h1>T"s't</h1>` erfolgreich

## ✅ Status API
- [x] statusApi.php erstellt
- [x] StatusApiController.php erstellt
- [x] Verwendet renderJson()
- [x] Session-basierte Filterung
- [x] JSON-Format mit allen Daten
- [x] Fehlerbehandlung

---

# Schnelltest

## 1. Session testen
```
1. Bestelle auf bestellung.php
2. Öffne kunde.php → Nur deine Pizzen
3. Neuer Browser → Warnung
```

## 2. Sicherheit testen
```
1. Adresse: <h1>T"s't</h1>
2. Bestelle
3. Alle Seiten zeigen Text (nicht HTML)
```

## 3. API testen
```
1. Bestelle auf bestellung.php
2. Öffne statusApi.php
3. JSON wird angezeigt
```

---

# Wichtige Code-Stellen

## Session speichern
```php
$_SESSION['ordering_id'] = $orderingId;
```

## Session auslesen
```php
if (!isset($_SESSION['ordering_id'])) {
    return ['orderItems' => [], 'hasOrder' => false];
}
$orderingId = $_SESSION['ordering_id'];
```

## Prepared Statement
```php
$stmt = $this->db->prepare("SELECT ... WHERE ordering_id = ?");
$stmt->bind_param("i", $orderingId);
$stmt->execute();
```

## XSS-Schutz
```php
<?= htmlspecialchars($variable) ?>
```

## JSON-Response
```php
$this->renderJson($data);
```

---

**Alle Anforderungen erfüllt!** ✅

