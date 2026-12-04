# MyPhCalender

## Version Und Aktualität
Version 0.4, Stand 2026-12-04

## Anforderungen

- Mein Kalender soll mindestens zwei Jahre Termine speichern können
- Ich möchte eine Wochenweise und eine Monatsweise Anzeige haben
- Der Kalender sollte das aktuelle Datum anzeigen
- Der Kalender sollte (regionale) Feiertage anzeigen
- Termine die man angelegt hat sollen angezeigt werden
- Man sollte Termine anlegen können
- Man sollte Termine bearbeiten können
- Man sollte Termine löschen können
- Der Kalender sollte Wochentage anzeigen
- Ein Termin soll Start und Enddatum und Zeit haben
- Ein Termin soll eine Beschreibung und einen Titel haben


## technische Basis

Das Projekt wird mit PHP und MySQL implementiert.
Das Frontend wird in simplem HTML/CSS (Bootstrap) implementiert.

## Ziele

- Erstellen eines Kalenders mit PHP und MySQL
- Ein strukturiertes Datenmodell ist dokumentiert
- Datenbank ist eingerichtet und mittels migrationen versioniert.
- Modul Kalender ist implementiert
- Modul Termine ist implementiert
- Modul Feiertage ist implementiert
- Modul Visualisierung/Frontend ist implementiert


## Zukünftige Entwicklung

- Erinnerungsfunktion


## Umsetzung

### Kalendermodul

Enthält die Daten für den Kalender, rendert aber keine Ansicht.
Ist prinzipiell statisch, Termine werden in der Terminklasse gelöst.
Die Zuordnung der Feiertage zum Ort soll im Kalendermodul stattfinden.
