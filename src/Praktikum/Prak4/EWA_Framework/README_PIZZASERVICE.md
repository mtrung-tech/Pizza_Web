# Pizzaservice MVC Implementierung

## Erstellte Struktur

### 1. **Bestellung (Speisekarte)**
- Einstiegspunkt: `bestellung.php`
- Controller: `App/Controller/BestellungController.php`
- Model: `App/Model/BestellungModel.php`
- View: `App/View/bestellung.view.php`

**Funktionen:**
- Anzeige der Pizzaliste aus der Datenbank
- Kunden können Pizzen auswählen und Adresse eingeben
- Bestellung wird in der Datenbank gespeichert

### 2. **Kunde (Lieferstatus)**
- Einstiegspunkt: `kunde.php`
- Controller: `App/Controller/KundeController.php`
- Model: `App/Model/KundeModel.php`
- View: `App/View/kunde.view.php`

**Funktionen:**
- Anzeige des aktuellen Bestellstatus
- Status: bestellt, im Ofen, fertig, unterwegs, geliefert
- **Wichtig:** Zeigt aktuell ALLE bestellten Pizzen an (von allen Kunden)
- Die Einschränkung auf den jeweiligen Kunden erfolgt in der nächsten Übung durch Sessions

### 3. **Bäcker (Pizzavorbereitung)**
- Einstiegspunkt: `baecker.php`
- Controller: `App/Controller/BaeckerController.php`
- Model: `App/Model/BaeckerModel.php`
- View: `App/View/baecker.view.php`

**Funktionen:**
- Anzeige aller Pizzen in Vorbereitung
- Aktualisierung des Status: bestellt → im Ofen → fertig

### 4. **Fahrer (Auslieferung)**
- Einstiegspunkt: `fahrer.php`
- Controller: `App/Controller/FahrerController.php`
- Model: `App/Model/FahrerModel.php`
- View: `App/View/fahrer.view.php`

**Funktionen:**
- Anzeige der auszuliefernden Bestellungen
- Aktualisierung des Status: fertig → unterwegs → geliefert

## MVC-Ablauf

### Beispiel mit Bestellung:

1. **Benutzer ruft auf:** `http://localhost/EWA_Framework/bestellung.php`

2. **Einstiegspunkt** (`bestellung.php`):
   ```php
   $controller = new BestellungController();
   $controller->handleRequest();
   ```

3. **Controller** (`BestellungController`):
   - `handleRequest()` → ruft `processData()` → `generateResponse()` auf
   - `processData()`: Verarbeitet POST-Daten (falls Bestellung vorhanden)
   - `getData()`: Holt Pizzaliste vom Model
   - `generateResponse()`: Rendert View mit Daten

4. **Model** (`BestellungModel`):
   - `getAllPizzas()`: Datenbankabfrage für Pizzaliste
   - `createOrder()`: Erstellt neue Bestellung
   - `addArticleToOrder()`: Fügt Pizza zur Bestellung hinzu

5. **View** (`bestellung.view.php`):
   - Empfängt Daten `$pizzas` vom Controller
   - Zeigt HTML mit dynamischen Daten an

## Datenbank-Konfiguration

Die Datenbank wurde in `BaseModel.php` konfiguriert:
- Host: `mariadb` (Docker) oder `localhost` (XAMPP)
- Benutzer: `public`
- Passwort: `public`
- Datenbank: `pizzaservice`

## Verwendung

1. **Docker starten:**
   ```bash
   docker-compose up -d
   ```

2. **Seiten aufrufen:**
   - Startseite: http://localhost/EWA_Framework/
   - Bestellung: http://localhost/EWA_Framework/bestellung.php
   - Lieferstatus: http://localhost/EWA_Framework/kunde.php
   - Bäcker: http://localhost/EWA_Framework/baecker.php
   - Fahrer: http://localhost/EWA_Framework/fahrer.php

3. **Pizza-Bilder kopieren:**
   - Kopieren Sie die Pizza-Bilder nach `assets/images/`
   - Stellen Sie sicher, dass die Dateinamen mit dem Feld `picture` in der Datenbank übereinstimmen

## Partials (Wiederverwendbare Komponenten)

- `partials/head.php`: HTML-Head, CSS, JS
- `partials/header.php`: Header mit Navigationsmenü
- `partials/footer.php`: Footer

## Bestellstatus (Status-Codes)

- `0`: bestellt
- `1`: im Ofen
- `2`: fertig
- `3`: unterwegs
- `4`: geliefert

## Erweiterung

Um neue Seiten zu erstellen, folgen Sie diesem Muster:
1. Erstellen Sie `{name}.php` (Einstiegspunkt)
2. Erstellen Sie `App/Controller/{Name}Controller.php`
3. Erstellen Sie `App/Model/{Name}Model.php` (falls Datenbank benötigt)
4. Erstellen Sie `App/View/{name}.view.php`

## Antworten auf die Übungsfragen

### Wo erfolgt der eigentliche Aufruf zur Erstellung einer HTML-Seite?

Der Aufruf erfolgt im **Einstiegspunkt** (z.B. `bestellung.php`), der den Controller instanziiert und `handleRequest()` aufruft.

### Was tun die Methoden getData(), generateResponse() und processData()? In welcher Reihenfolge werden sie aufgerufen?

**Reihenfolge:**
1. **processData()** - Wird ZUERST aufgerufen
   - Verarbeitet eingehende Daten (POST/GET)
   - Führt Create/Update/Delete-Operationen aus

2. **getData()** - Wird DANACH aufgerufen (innerhalb von generateResponse)
   - Holt Daten vom Model
   - Gibt Array mit Daten zurück

3. **generateResponse()** - Wird ZULETZT aufgerufen
   - Ruft getData() auf
   - Rendert die View mit renderHtml() oder renderJson()

### Was passiert im Controller, Model und View?

**Controller:**
- Koordiniert die Geschäftslogik
- Verarbeitet Benutzeranfragen
- Ruft Model auf, um Daten zu holen/speichern
- Wählt View zur Anzeige aus

**Model:**
- Verbindet sich mit der Datenbank (extends BaseModel)
- Führt CRUD-Operationen aus
- Gibt Daten an Controller zurück

**View:**
- Zeigt nur HTML an
- Empfängt Daten vom Controller
- Enthält keine Geschäftslogik

### Was sind Partials?

**Partials** sind wiederverwendbare HTML-Komponenten:
- `head.php`: `<head>`, `<title>`, CSS/JS-Links
- `header.php`: Header mit Navigation
- `footer.php`: Footer, schließt `</body></html>`
- Werden mit `require` in andere Views eingebunden
- Vermeiden Code-Duplikation
