# Zusammenfassung der Aufgabe

## ✅ Erledigte Anforderungen

### 1. Framework-Verständnis
- ✅ EWA_Framework heruntergeladen und integriert
- ✅ MVC-Architektur verstanden
- ✅ Zusammenspiel der Klassen analysiert

### 2. Dynamische Seitengenerierung mittels MVC-Architektur

Für jede Seite wurden erstellt:
- **Einstiegspunkt** (`{name}.php`)
- **Controller** (`{Name}Controller.php`)
- **View** (`{name}.view.php`)
- **Model** (`{Name}Model.php` - falls Datenbankzugriff nötig)

#### Erstellte Seiten:

**a) Bestellung (Speisekarte)**
- ✅ `bestellung.php` → `BestellungController` → `BestellungModel` → `bestellung.view.php`
- ✅ Zeigt alle Pizzen aus der Datenbank an
- ✅ Ermöglicht Bestellung mit Adresseingabe
- ✅ Speichert Bestellung in der Datenbank

**b) Kunde (Lieferstatus)**
- ✅ `kunde.php` → `KundeController` → `KundeModel` → `kunde.view.php`
- ✅ Zeigt ALLE bestellten Pizzen an (wie gefordert)
- ✅ Zeigt Status: bestellt, im Ofen, fertig, unterwegs, geliefert
- ⏳ Einschränkung auf jeweiligen Kunden erfolgt später durch Sessions

**c) Fahrer (Auslieferung)**
- ✅ `fahrer.php` → `FahrerController` → `FahrerModel` → `fahrer.view.php`
- ✅ Zeigt auszuliefernde Bestellungen an
- ✅ Ermöglicht Statusaktualisierung (fertig → unterwegs → geliefert)

**d) Index (Startseite)**
- ✅ `index.php` → `IndexController` → `index.view.php`
- ✅ Navigation zu allen Seiten

### 3. Hinweise befolgt

✅ **error_reporting(E_ALL)** 
- Implementiert in `DebugHelper.php` im Constructor
- Wird in jedem Einstiegspunkt geladen

✅ **HTML-Ausgaben nur in Views/Partials**
- Alle HTML-Ausgaben befinden sich in `App/View/`
- Controller verwenden nur `renderHtml()` aus `BaseController`

✅ **Gemeinsame Funktionalität in BaseController/BaseModel**
- `renderHtml()` und `renderJson()` in `BaseController.php`
- Datenbankverbindung in `BaseModel.php`

✅ **Kundenseite zeigt alle Pizzen**
- Wie gefordert: "Die Kundenseite setzen Sie vorerst so um, dass alle bestellten Pizzen angezeigt werden"
- Hinweis im View: "Die Einschränkung auf den jeweiligen Kunden erfolgt in der nächsten Übung durch Sessions"

### 4. Partials erstellt

✅ **head.php**
- HTML-Kopf mit `<head>`, `<title>`, CSS/JS-Links
- Unterstützt `$pageTitle` und `$title` Variablen

✅ **header.php**
- Header mit Pizzeria-Logo/Name
- Navigationsmenü zu allen Seiten

✅ **footer.php**
- Footer mit Impressum und Allergene
- Copyright-Hinweis

## Antworten auf die Übungsfragen

### 1. Wo erfolgt der eigentliche Aufruf zur Erstellung einer HTML-Seite?

Der Aufruf erfolgt im **Einstiegspunkt** (z.B. `bestellung.php`):
```php
$controller = new BestellungController();
$controller->handleRequest();
```

### 2. Was tun die Methoden getData(), generateResponse() und processData()? In welcher Reihenfolge werden sie aufgerufen?

**Reihenfolge im handleRequest():**

1. **processData()** - ZUERST
   - Verarbeitet POST/GET-Daten
   - Führt Create/Update/Delete aus
   - Beispiel: Bestellung speichern

2. **getData()** - DANACH (privat, wird von generateResponse aufgerufen)
   - Holt Daten vom Model
   - Gibt Array zurück
   - Beispiel: Pizzaliste holen

3. **generateResponse()** - ZULETZT
   - Ruft getData() auf
   - Rendert View mit renderHtml()
   - Gibt HTML aus

### 3. Was passiert im Controller, Model und View?

**Controller** (z.B. `BestellungController.php`):
- Koordiniert die Geschäftslogik
- Verarbeitet Benutzeranfragen (POST/GET)
- Ruft Model auf für Datenbankoperationen
- Wählt View zur Anzeige aus
- Keine HTML-Ausgabe!

**Model** (z.B. `BestellungModel.php`):
- Extends `BaseModel` (Datenbankverbindung)
- Führt CRUD-Operationen aus
- Gibt Daten an Controller zurück
- Keine HTML-Ausgabe!
- Keine Geschäftslogik!

**View** (z.B. `bestellung.view.php`):
- Zeigt HTML an
- Empfängt Daten vom Controller als Variablen
- Verwendet PHP nur für Ausgabe (echo, foreach, if)
- Keine Geschäftslogik!
- Keine Datenbankzugriffe!

### 4. Was sind Partials?

**Partials** sind wiederverwendbare HTML-Komponenten:
- Vermeiden Code-Duplikation
- Werden mit `require` eingebunden
- Beispiele:
  - `head.php`: HTML-Kopf
  - `header.php`: Navigation
  - `footer.php`: Fußzeile

## Datenbankstruktur

Die Anwendung nutzt die vorhandene `pizzaservice` Datenbank:

**Tabellen:**
- `article`: Pizzen (id, name, picture, price)
- `ordering`: Bestellungen (id, address, ordering_time)
- `ordered_article`: Bestellpositionen (id, ordering_id, article_id, status)

**Status-Codes:**
- 0 = bestellt
- 1 = im Ofen
- 2 = fertig
- 3 = unterwegs
- 4 = geliefert

## Testen

1. Docker starten: `docker-compose up -d`
2. Startseite öffnen: http://localhost/EWA_Framework/
3. Navigation testen:
   - Bestellung aufgeben
   - Status ansehen (zeigt alle Pizzen)
   - Fahrer-Ansicht testen

## Nächste Schritte (für spätere Übungen)

- [ ] Sessions implementieren für Kundenzuordnung
- [ ] Bäcker-Seite erstellen
- [ ] JavaScript für dynamische Warenkorb-Berechnung
- [ ] AJAX für Live-Status-Updates
- [ ] Authentifizierung für Fahrer/Bäcker

## Projektstruktur

```
EWA_Framework/
├── index.php                    # Startseite
├── bestellung.php               # Bestellseite
├── kunde.php                    # Kundenseite
├── fahrer.php                   # Fahrerseite
├── App/
│   ├── Core/
│   │   ├── BaseController.php   # Basis-Controller
│   │   ├── BaseModel.php        # Basis-Model (DB)
│   │   └── DebugHelper.php      # Debug-Tool
│   ├── Controller/
│   │   ├── IndexController.php
│   │   ├── BestellungController.php
│   │   ├── KundeController.php
│   │   └── FahrerController.php
│   ├── Model/
│   │   ├── BestellungModel.php
│   │   ├── KundeModel.php
│   │   └── FahrerModel.php
│   └── View/
│       ├── index.view.php
│       ├── bestellung.view.php
│       ├── kunde.view.php
│       ├── fahrer.view.php
│       └── partials/
│           ├── head.php
│           ├── header.php
│           └── footer.php
└── assets/
    ├── css/
    │   └── style.css
    ├── js/
    │   └── script.js
    └── images/
        └── pizza.png
```
