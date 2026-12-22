# book-a-flight database & collection

Flight inventory is stored in a ProcessMaker Collection (`Book a Flight Inventory`) rather than custom SQL tables.

## Collection: `Book a Flight Inventory`

- **Schema screen:** `projects/book-a-flight/screens/book-a-flight-inventory-record.yaml` (`book-a-flight-inventory-record`)
- **Seed data:** `projects/book-a-flight/collections/flights-inventory.json`
- **Deployed collection_id:** _(local only — not yet deployed)_

### Record fields

| Field | Type | Example | Notes |
| --- | --- | --- | --- |
| `flightNumber` | string | `PM-101` | Unique flight identifier |
| `airline` | string | `ProcessAir` | Operating carrier |
| `origin` | string | `JFK` | 3-letter IATA airport code |
| `destination` | string | `LAX` | 3-letter IATA airport code |
| `departureDate` | string | `2026-12-28` | `YYYY-MM-DD` |
| `departureTime` | string | `08:30` | Local `HH:MM` |
| `arrivalTime` | string | `11:45` | Local `HH:MM` |
| `durationMinutes` | integer | `375` | Total flight duration |
| `cabinClass` | string | `economy` | `economy`, `premium_economy`, `business`, `first` |
| `baseFare` | number | `249.00` | Per-passenger base fare (USD) |
| `seatsAvailable` | integer | `14` | Remaining seats |
| `currency` | string | `USD` | ISO 4217 currency code |
