# OpenAPI Coverage Analyzer

Zählt, wie viele Operationen der OpenAPI-Spezifikationen unter `docs/OpenAPI/` das SDK tatsächlich aufruft. Eine Operation ist eine Methode mit Pfad, etwa `GET /clients/{client-id}`. Desktop- und Online-Dienste werden gemeinsam gezählt.

Das Werkzeug nutzt dieselbe Zählung wie `tests/API/OpenApiPathTest.php` (Baustein `tests/Support/OpenApiCoverage.php`). Es meldet also nie etwas anderes als der Test.

## Verwendung

```bash
# Desktop und Online (Standard)
php tools/OpenApiCoverageAnalyzer.php

# Nur eine Art
php tools/OpenApiCoverageAnalyzer.php --type=Desktop
php tools/OpenApiCoverageAnalyzer.php --type=Online

# Fehlende Operationen je Domäne auflisten
php tools/OpenApiCoverageAnalyzer.php --missing

# Bericht als JSON bzw. Markdown schreiben
php tools/OpenApiCoverageAnalyzer.php --json=coverage.json --md=coverage.md
```

Das Werkzeug braucht die Entwicklungsabhängigkeiten (`composer install` mit `require-dev`), weil es den Autoloader der Tests nutzt.

## Optionen

| Option | Beschreibung |
| --- | --- |
| `--type=TYPE` | Nur `Desktop` oder `Online`; Groß-/Kleinschreibung egal. Ohne Angabe beide. |
| `--all` | Beide Arten; gleichbedeutend mit dem Aufruf ohne `--type` |
| `--missing` | Fehlende Operationen unter jeder Domäne auflisten |
| `--json=FILE` | Bericht als JSON schreiben |
| `--md=FILE` | Bericht als Markdown schreiben |
| `--help` | Hilfe anzeigen |

Der Exit-Code ist `1`, sobald eine Operation fehlt. So lässt sich das Werkzeug in CI einsetzen. Die eigentliche Sperre ist aber der Test.

## So wird gezählt

- **Spezifikation je Domäne:** `tests/Support/OpenApiSpecs.php` findet die Datei über ihr Präfix und nimmt die höchste Version. Desktop-Domänen sind die Schlüssel von `OpenApiSpecs::DESKTOP`. Online-Domänen sind die Namen der `OnlineService`-Fälle.
- **Aufrufe:** `tests/Support/OpenApiProbe.php` ruft jede öffentliche Methode jedes Endpunkts gegen einen Mock-Client auf. Das geschieht in den Varianten Vorgabe, ohne Setter, Wahrheitswert-Setter an und optionale IDs `null`. Jeder aufgezeichnete Request wird einer Operation der Spezifikation zugeordnet.
- **Gemeinsame Endpunkte:** Die eAU-Sandbox (`HrEauSandbox`) hat eine eigene Spezifikation und nutzt die Endpunkte von `HrEau`. `OpenApiCoverage::SAME_ENDPOINTS` zählt deren Aufrufe für beide Dienste.

## Ausgabe

```text
Art      Domäne                       Spezifikation                               Abgedeckt     Quote
Desktop  Accounting                   Accounting-1.7.4.4.json                       70/70      100.0 %
Desktop  ClientMasterData             Client Master Data-1.7.1.json                 43/43      100.0 %
...
Online   SmartTransferInbound         smarttransfer_inbound-1.2.6.json              39/39      100.0 %

Gesamt: 593 von 593 Operationen (100.0 %)
```

## Vollständigkeit im Test

`OpenApiPathTest` prüft beide Richtungen:

- Jeder Pfad, den das SDK baut, steht in der Spezifikation. Ausnahmen sind `@deprecated`-Methoden in `WITHOUT_SPEC_OPERATION`, jeweils mit Grund.
- Jede Operation der Spezifikation wird erreicht.

Was beim Einspielen einer neuen Spezifikation noch fehlt, kommt nach `tests/API/baselines/missing-operations.php`. Diese Liste darf nur schrumpfen; ein erledigter Eintrag lässt den Test scheitern, bis er entfernt ist. Derzeit ist sie leer.

## Neue Spezifikation einspielen

1. Datei unter `docs/OpenAPI/Desktop/` bzw. `docs/OpenAPI/Online/` ablegen, Name `<Präfix><Version>.json`. Die ältere Version kann entfallen; gefunden wird immer die höchste.
2. Neues Produkt:
   - Desktop: Präfix in `OpenApiSpecs::DESKTOP` eintragen.
   - Online: einen `OnlineService`-Fall mit `specFilePattern()`, Host und Basispfad anlegen.
3. `php tools/OpenApiCoverageAnalyzer.php --missing` zeigt, was fehlt. Bis es umgesetzt ist, steht es in der Baseline.
