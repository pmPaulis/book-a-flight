# book-a-flight frontend

Domain-specific Vue and Screen Builder inventory. **Build, catalog, and publish:** [screen-builder.md](../../screen-builder.md).

Vue 2 + BootstrapVue. Official tags: `resources/js/designer/public-screen-components.json`.

## Components

| Story group (`Projects/BookAFlight/…`) | Root component | Children (catalog / local) |
| --- | --- | --- |
| `Projects/BookAFlight/Search` | `BookAFlightSearch` | — |
| `Projects/BookAFlight/Select` | `BookAFlightSelect` | — |
| `Projects/BookAFlight/Passengers` | `BookAFlightPassengers` | — |
| `Projects/BookAFlight/Payment` | `BookAFlightPayment` | — |
| `Projects/BookAFlight/Confirmation` | `BookAFlightConfirmation` | — |

## Screens

| Screen title | YAML | Vue root |
| --- | --- | --- |
| `book-a-flight-search` | `projects/book-a-flight/screens/book-a-flight-search.yaml` | `resources/js/projects/bookAFlight/search/BookAFlightSearch.vue` |
| `book-a-flight-select` | `projects/book-a-flight/screens/book-a-flight-select.yaml` | `resources/js/projects/bookAFlight/select/BookAFlightSelect.vue` |
| `book-a-flight-passengers` | `projects/book-a-flight/screens/book-a-flight-passengers.yaml` | `resources/js/projects/bookAFlight/passengers/BookAFlightPassengers.vue` |
| `book-a-flight-payment` | `projects/book-a-flight/screens/book-a-flight-payment.yaml` | `resources/js/projects/bookAFlight/payment/BookAFlightPayment.vue` |
| `book-a-flight-confirmation` | `projects/book-a-flight/screens/book-a-flight-confirmation.yaml` | `resources/js/projects/bookAFlight/confirmation/BookAFlightConfirmation.vue` |

## Screen Builder

FORM/DISPLAY YAML uses `VueComponentRenderTemplate` with `contentVue`, `handlerVue`, and catalog `components`. All `handlerVue` blocks guard `this.data` before reading or writing.

## Build (this package)

```bash
npm run prod
php artisan vendor:publish --tag=book-a-flight --force
```
