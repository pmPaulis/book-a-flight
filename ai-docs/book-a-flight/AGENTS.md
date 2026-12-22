# book-a-flight

End-to-end one-way flight booking workflow with ProcessMaker Collection inventory, multi-passenger capture, automated pricing, simulated payment, and booking confirmation.

## Architecture

- [database.md](./architecture/database.md) — ProcessMaker Collection inventory schema and seeded sample flights
- [workflow.md](./architecture/workflow.md) — BPMN process, tasks, gateways, and data contract
- [frontend.md](./architecture/frontend.md) — Vue screens and catalog (package build: [screen-builder.md](../screen-builder.md))

## BPMN

| File | Process name | process_id |
| --- | --- | --- |
| `projects/book-a-flight/bpmn/book-a-flight-booking.xml` | `Book a Flight` | _(local only — not yet deployed)_ |

## Screens (`pm:screenRef` → YAML → Vue)

| Screen title | Type | YAML | Vue root |
| --- | --- | --- | --- |
| `book-a-flight-search` | FORM | `projects/book-a-flight/screens/book-a-flight-search.yaml` | `resources/js/projects/bookAFlight/search/BookAFlightSearch.vue` |
| `book-a-flight-select` | FORM | `projects/book-a-flight/screens/book-a-flight-select.yaml` | `resources/js/projects/bookAFlight/select/BookAFlightSelect.vue` |
| `book-a-flight-passengers` | FORM | `projects/book-a-flight/screens/book-a-flight-passengers.yaml` | `resources/js/projects/bookAFlight/passengers/BookAFlightPassengers.vue` |
| `book-a-flight-payment` | FORM | `projects/book-a-flight/screens/book-a-flight-payment.yaml` | `resources/js/projects/bookAFlight/payment/BookAFlightPayment.vue` |
| `book-a-flight-confirmation` | DISPLAY | `projects/book-a-flight/screens/book-a-flight-confirmation.yaml` | `resources/js/projects/bookAFlight/confirmation/BookAFlightConfirmation.vue` |
| `book-a-flight-inventory-record` | FORM | `projects/book-a-flight/screens/book-a-flight-inventory-record.yaml` | _(native Screen Builder schema for Collection)_ |

## Scripts (`pm:scriptRef` → PHP → use case)

| Script title | Wrapper | Use case |
| --- | --- | --- |
| `book-a-flight-search-flights` | `projects/book-a-flight/scripts/book-a-flight-search-flights.php` | `ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases\SearchFlightsUseCase` |
| `book-a-flight-calculate-price` | `projects/book-a-flight/scripts/book-a-flight-calculate-price.php` | `ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases\CalculatePriceUseCase` |
| `book-a-flight-issue-booking` | `projects/book-a-flight/scripts/book-a-flight-issue-booking.php` | `ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases\IssueBookingReferenceUseCase` |

## Table prefix

`baf_` (no custom SQL tables required; flight inventory is stored in a ProcessMaker Collection).
