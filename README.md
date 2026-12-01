# Laboration 2 – Min bucketlist

En webbplats byggd med HTML, CSS, objektorienterad PHP och MySQL/MariaDB, gjord som Laboration 2 – Introduktion till PHP.

På webbplatsen kan man lägga till, visa och radera saker i en bucketlist, alltså mål och drömmar man vill uppnå under sin livstid.

**Publicerad webbplats:** _länk läggs till efter publicering_

## Funktioner

- Lägga till saker via ett formulär med validering och tydliga felmeddelanden. Tomma värden sparas inte.
- Visa alla saker med namn, beskrivning, prioritet och datum när de lades till.
- Radera saker från listan.
- Responsiv design som fungerar på både mobil och dator.

## Sidor

| Fil | Innehåll |
|---|---|
| `index.php` | Startsida med information om uppgiften och reflektioner om PHP |
| `bucketlist.php` | Bucketlistan, med möjlighet att radera saker |
| `add.php` | Formulär för att lägga till saker |
| `ai.php` | Redovisning av hur AI-verktyg har använts |

## Filstruktur

```
├── index.php
├── bucketlist.php
├── add.php
├── ai.php
├── install.php                  Skapar tabellen i databasen
├── css/
│   └── stylesheet.css
├── docs/
│   ├── er-diagram.png
│   └── uml-diagram.png
└── includes/
    ├── config.sample.php        Mall för config.php
    ├── header.php
    ├── footer.php
    └── classes/
        └── Bucketlist.class.php
```

`includes/config.php` finns inte i repot eftersom den innehåller inloggningsuppgifter till databasen.

## Databas

Tabellen `bucketlist`:

| Fält | Datatyp | Beskrivning |
|---|---|---|
| `id` | INT | Primärnyckel, räknas upp automatiskt |
| `name` | VARCHAR(100) | Namn på saken |
| `description` | TEXT | Beskrivning av saken |
| `priority` | TINYINT | Prioritet 1–5, där 1 är högst |
| `created_at` | TIMESTAMP | Datum när saken lades till, sätts automatiskt |

![ER-diagram](docs/er-diagram.png)

## Klass

Klassen `Bucketlist` sköter anslutningen till databasen och all hantering av data: hämta, lägga till och radera saker. Set-metoderna kontrollerar att värdena inte är tomma innan något sparas.

![UML-diagram](docs/uml-diagram.png)

## Installation

1. Klona repot.
2. Kopiera `includes/config.sample.php` till `includes/config.php` och fyll i dina databasuppgifter.
3. Gå till `install.php` i webbläsaren en gång. Den skapar tabellen och lägger in en testrad.
   **OBS:** `install.php` tar bort tabellen om den redan finns, så allt i listan raderas om den körs igen.
4. Öppna `index.php`.
