# Änderungen

Was Aufrufer bemerken. Ältere Stände: siehe
[Tags auf GitHub](https://github.com/daniel-jorg-schuppelius/datev-php-sdk/tags).

## 1.5.0 (2026-12-25)

### Sicherheit

- **Der Desktop-Client prüft das TLS-Zertifikat.** Die lokale DATEV-Installation nutzt meist
  ein selbstsigniertes; dann nennt `caBundle:` (oder `setCaBundle()`) dessen PEM-Datei. Ohne
  sie scheitert die Verbindung mit einer Ausnahme und einem Hinweis im Log. `verifySSL: false`
  schaltet die Prüfung ausdrücklich ab.
- Folgeseiten werden immer auf dem Host des Dienstes geladen, auch wenn die Antwort einen
  anderen nennt.
- Lohn-, Buchungs- und Belegdaten stehen nicht mehr im Debug-Log, nur Feldnamen und Größen.
  `Notify-Auth` und `X-DATEV-Client-Secret` werden geschwärzt.
- Eine fehlende oder leere ID, `.` und `..` werfen `InvalidArgumentException`; alle IDs
  werden kodiert.

### Senden

- Ungültige Werte, unbekannte Felder und verletzte Grenzen werfen vor der Anfrage
  `InvalidArgumentException` mit allen betroffenen Feldern. Vorab nennt sie
  `getPayloadErrors()`. Bisher ging der Datensatz ohne das Feld hinaus.
- `new X()` bleibt leer. Bisher gingen die Währung AED, die ID 0 oder zufällige GUIDs mit.
- Statuscodes folgen der Spezifikation: Ein angelegter Buchungsstapel wird nicht mehr als
  Fehler gemeldet. `InternalCostServices::create()` gibt bei Erfolg `null` zurück.
- Anlegende PUT- und DELETE-Aufrufe werden nicht mehr automatisch wiederholt.
- Antwortet DATEV auf eine Liste mit 409, liefert der Aufruf das Ergebnis je Satz.
- Datumsfelder gehen im Format der Spezifikation hinaus. Eine Angabe ohne Zeitzone gilt als
  deutsche Ortszeit.

### Lesen

- Ein `null`, ein fehlendes Feld oder ein unpassender Wert lässt nur dieses Feld leer. 144
  Getter sind deshalb nullbar; eine statische Analyse kann das melden.
- Datumsangaben werden nur als ISO 8601 oder `TT.MM.JJJJ` gelesen. Leerer Text ist kein
  Datum, bisher wurde daraus der aktuelle Zeitpunkt.
- `iterateLinkPages()` folgt auch Links, die nur aus der Abfrage bestehen
  (`<?skip=200&top=100>`). Die Mandantenliste endete bisher nach der ersten Seite.
- 391 neue Getter. Felder, die keine Spezifikation kennt, sind `@deprecated`.
- `DocumentFilesEndpoint::getFileStream()` liefert große Dateien als Stream; `upload()` nimmt
  einen Stream an.

### Voraussetzungen

- PHP 8.6 ist zugelassen.
- `php-api-toolkit` ab 2.14.
- Direkt genutzte Pakete und Erweiterungen (Guzzle, PSR, ctype, json, mbstring) sind
  deklariert.
