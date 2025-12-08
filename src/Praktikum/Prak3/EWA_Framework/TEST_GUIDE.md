# 🧪 Test-Leitfaden - Pizzaservice MVC

## Anleitung zum Testen des gesamten Systems

### Schritt 1: Docker starten

```bash
docker-compose up -d
```

Container-Status prüfen:
```bash
docker ps
```

---

### Schritt 2: Datenbankverbindung testen

phpMyAdmin aufrufen: http://localhost:8085/

**Login:**
- Benutzername: `root`
- Passwort: `ganzGeheim` (aus env.txt)

**Prüfen:**
- ✅ Datenbank `pizzaservice` existiert
- ✅ Tabelle `article` enthält 3-4 Pizzen
- ✅ Tabellen `ordering` und `ordered_article` existieren

---

### Schritt 3: Vollständigen Workflow testen

#### 🍕 **Test 1: Bestellung aufgeben**

1. Aufrufen: http://localhost/EWA_Framework/bestellung.php
2. Prüfen:
   - ✅ Pizzaliste aus Datenbank wird angezeigt
   - ✅ Pizzabilder werden angezeigt
   - ✅ Preise werden angezeigt
3. 2-3 Pizzen in der Select-Box auswählen
4. Adresse eingeben: "Teststraße 123, 64289 Darmstadt"
5. "Bestellen" klicken
6. Ergebnis:
   - ✅ Weiterleitung zur Kundenseite
   - ✅ In phpMyAdmin: Neue Bestellung in Tabelle `ordering`
   - ✅ In phpMyAdmin: Neue Einträge in `ordered_article` mit Status = 0

---

#### 👤 **Test 2: Status anzeigen (Kunde)**

1. Aufrufen: http://localhost/EWA_Framework/kunde.php
2. Prüfen:
   - ✅ ALLE bestellten Pizzen werden angezeigt (von allen Bestellungen)
   - ✅ Jede Pizza hat Statustext: "bestellt", "im Ofen", "fertig", "unterwegs", "geliefert"
   - ✅ Lieferadresse wird angezeigt
3. Neu bestellte Pizzen müssen Status = "bestellt" haben

---

#### 👨‍🍳 **Test 3: Bäcker bereitet Pizza zu**

1. Aufrufen: http://localhost/EWA_Framework/baecker.php
2. Prüfen:
   - ✅ Tabelle mit folgenden Spalten wird angezeigt:
     - Bestellung # (Bestellnummer)
     - Adresse (Lieferadresse)
     - Pizza (Pizzaname)
     - Radio-Buttons: bestellt | im Ofen | fertig
   - ✅ Neu bestellte Pizzen erscheinen in der Liste
   - ✅ Radio-Button "bestellt" ist ausgewählt
3. Radio-Button "im Ofen" für eine Pizza auswählen
4. Radio-Button "fertig" für eine andere Pizza auswählen
5. "Aktualisieren" klicken
6. Ergebnis:
   - ✅ Seite wird neu geladen
   - ✅ Radio-Buttons sind korrekt aktualisiert
   - ✅ In phpMyAdmin: Status in `ordered_article` wurde geändert (1 oder 2)

---

#### 🚗 **Test 4: Fahrer liefert aus**

1. Aufrufen: http://localhost/EWA_Framework/fahrer.php
2. **Hinweis:** Nur Bestellungen mit Status >= 2 (fertig) werden angezeigt
3. Falls nichts angezeigt wird:
   - Zurück zum Bäcker
   - Alle Pizzen auf "fertig" setzen
   - Fahrerseite neu laden
4. Prüfen:
   - ✅ Fieldsets nach Bestellung gruppiert werden angezeigt
   - ✅ Jedes Fieldset enthält:
     - Lieferadresse
     - Gesamtpreis
     - Liste der Pizzen
     - Radio-Buttons: fertig | unterwegs | geliefert
5. "unterwegs" für eine Bestellung auswählen
6. "Status senden" klicken
7. Ergebnis:
   - ✅ Seite wird neu geladen
   - ✅ Radio-Buttons sind aktualisiert
   - ✅ In phpMyAdmin: Status = 3

---

#### 🔄 **Test 5: Vollständiger Workflow**

**Szenario:** Neue Bestellung von Anfang bis Ende verfolgen

1. **Bestellung:** 2 Pizzen bestellen (Margherita, Salami)
   - Anfangsstatus: 0 (bestellt)

2. **Kunde:** Status anzeigen
   - 2 Pizzen mit Status "bestellt" sichtbar

3. **Bäcker:** Zubereitung
   - Margherita: bestellt → im Ofen (Status = 1)
   - Salami: bestellt → fertig (Status = 2)

4. **Kunde:** Erneut prüfen
   - Margherita: "im Ofen"
   - Salami: "fertig"

5. **Bäcker:** Margherita fertigstellen
   - Margherita: im Ofen → fertig (Status = 2)

6. **Fahrer:** Auslieferung
   - Bestellung erscheint (beide Pizzen fertig)
   - Auf "unterwegs" setzen (Status = 3)

7. **Kunde:** Erneut prüfen
   - Beide Pizzen: "unterwegs"

8. **Fahrer:** Auslieferung abschließen
   - Auf "geliefert" setzen (Status = 4)

9. **Kunde:** Erneut prüfen
   - Beide Pizzen: "geliefert"

10. **Fahrer:** Prüfen
    - Bestellung wird nicht mehr angezeigt (Status = 4, abgeschlossen)

---

### Schritt 4: Datenbankabfragen testen

In phpMyAdmin folgende Abfragen ausführen:

#### Abfrage 1: Alle Bestellungen anzeigen
```sql
SELECT 
    o.ordering_id,
    o.address,
    o.ordering_time,
    a.name,
    oa.status
FROM ordering o
JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
JOIN article a ON oa.article_id = a.article_id
ORDER BY o.ordering_time DESC;
```

#### Abfrage 2: Pizzen nach Status zählen
```sql
SELECT 
    status,
    COUNT(*) as anzahl,
    CASE status
        WHEN 0 THEN 'bestellt'
        WHEN 1 THEN 'im Ofen'
        WHEN 2 THEN 'fertig'
        WHEN 3 THEN 'unterwegs'
        WHEN 4 THEN 'geliefert'
    END as status_text
FROM ordered_article
GROUP BY status;
```

#### Abfrage 3: Gesamtumsatz
```sql
SELECT 
    SUM(a.price) as gesamtumsatz
FROM ordered_article oa
JOIN article a ON oa.article_id = a.article_id;
```

---

### Schritt 5: Fehlerbehandlung testen

#### Test 1: Datenbankverbindungsfehler
1. MariaDB-Container stoppen: `docker stop ewa_lab_mariadb`
2. Beliebige Seite aufrufen
3. Ergebnis: ✅ Fehlermeldung "DB connection failed" wird angezeigt
4. Neu starten: `docker start ewa_lab_mariadb`

#### Test 2: Leeres Formular absenden
1. Bestellseite aufrufen
2. Keine Pizza auswählen, keine Adresse eingeben
3. "Bestellen" klicken
4. Ergebnis: ✅ Keine Bestellung wird erstellt (Validierung)

#### Test 3: Ungültige Daten
1. In phpMyAdmin Status = 99 setzen
2. Kundenseite aufrufen
3. Ergebnis: ✅ "unbekannt" wird angezeigt

---

### Schritt 6: Performance testen

#### Test mit vielen Bestellungen:

```sql
-- 10 Test-Bestellungen erstellen
INSERT INTO ordering (address) VALUES 
('Test 1'), ('Test 2'), ('Test 3'), ('Test 4'), ('Test 5'),
('Test 6'), ('Test 7'), ('Test 8'), ('Test 9'), ('Test 10');

-- Pizzen für jede Bestellung hinzufügen
INSERT INTO ordered_article (ordering_id, article_id, status)
SELECT o.ordering_id, 1, 0
FROM ordering o
WHERE o.address LIKE 'Test%';
```

Prüfen:
- ✅ Bäckerseite lädt schnell
- ✅ Fahrerseite lädt schnell
- ✅ Kein N+1-Query-Problem

---

## ✅ Vollständige Test-Checkliste

- [ ] Docker-Container laufen
- [ ] Datenbankverbindung erfolgreich
- [ ] Bestellung: Neue Bestellung erstellen
- [ ] Kunde: Alle Bestellungen anzeigen
- [ ] Bäcker: Status 0→1→2 aktualisieren
- [ ] Fahrer: Status 2→3→4 aktualisieren
- [ ] Vollständiger Workflow von Anfang bis Ende
- [ ] Datenbankabfragen korrekt
- [ ] Fehlerbehandlung funktioniert
- [ ] Performance gut bei vielen Bestellungen

---

## 🐛 Fehlerbehebung

### Problem: Keine Pizzen in Bestellung sichtbar
**Lösung:** Prüfen, ob Tabelle `article` Daten enthält

### Problem: Fahrer zeigt keine Bestellungen
**Lösung:** Sicherstellen, dass Pizzen Status >= 2 (fertig) haben

### Problem: Status wird nicht aktualisiert
**Lösung:** 
1. Formular-Name-Attribute prüfen
2. POST-Daten in processData() prüfen
3. SQL-UPDATE-Abfrage prüfen

### Problem: Bilder werden nicht angezeigt
**Lösung:** 
1. Dateien in `assets/images/` vorhanden prüfen
2. Pfad in CSS prüfen
3. Berechtigungen prüfen

---

## 📝 Test-Berichtsvorlage

```
Testdatum: ___________
Tester: ___________

✅ Datenbankverbindung: BESTANDEN / NICHT BESTANDEN
✅ Bestellseite: BESTANDEN / NICHT BESTANDEN
✅ Kundenseite: BESTANDEN / NICHT BESTANDEN
✅ Bäckerseite: BESTANDEN / NICHT BESTANDEN
✅ Fahrerseite: BESTANDEN / NICHT BESTANDEN
✅ Vollständiger Workflow: BESTANDEN / NICHT BESTANDEN
✅ Fehlerbehandlung: BESTANDEN / NICHT BESTANDEN

Anmerkungen:
_________________________________
_________________________________
```
