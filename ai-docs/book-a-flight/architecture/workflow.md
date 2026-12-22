# book-a-flight workflow

## Process

- **File:** `projects/book-a-flight/bpmn/book-a-flight-booking.xml`
- **Process name:** `Book a Flight`
- **Trip type:** One-way only
- **Travelers:** Multiple passengers per booking (1–9)

## Flow

1. **Start Event** (`StartEvent_1`)
2. **Search Flights** (`Task_SearchFlights`, User Task) — screen `${screen:book-a-flight-search}`
3. **Find Matching Flights** (`Task_FindFlights`, Script Task) — script `${script:book-a-flight-search-flights}`
4. **Flights Found?** (`Gateway_FlightsFound`, Exclusive Gateway)
   - `hasResults == true` → **Select Flight**
   - Default (`hasResults == false`) → loops back to **Search Flights** with `searchAttempted = true`
5. **Select Flight** (`Task_SelectFlight`, User Task) — screen `${screen:book-a-flight-select}`
6. **Enter Passenger Details** (`Task_PassengerDetails`, User Task) — screen `${screen:book-a-flight-passengers}`
7. **Calculate Price** (`Task_CalculatePrice`, Script Task) — script `${script:book-a-flight-calculate-price}`
8. **Confirm Payment** (`Task_ConfirmPayment`, User Task) — screen `${screen:book-a-flight-payment}`
9. **Issue Booking Reference** (`Task_IssueBooking`, Script Task) — script `${script:book-a-flight-issue-booking}`
10. **Booking Confirmation** (`Task_Confirmation`, User Task) — screen `${screen:book-a-flight-confirmation}`
11. **End Event** (`EndEvent_1`)

## Process Data Contract

| Key | Written by | Type | Description |
| --- | --- | --- | --- |
| `origin` | `book-a-flight-search` | string | 3-letter IATA origin code |
| `destination` | `book-a-flight-search` | string | 3-letter IATA destination code |
| `departureDate` | `book-a-flight-search` | string | `YYYY-MM-DD` |
| `cabinClass` | `book-a-flight-search` | string | `economy`, `premium_economy`, `business`, `first` |
| `passengerCount` | `book-a-flight-search` | integer | Number of travelers (1–9) |
| `searchResults` | `book-a-flight-search-flights` | array | Matching flight objects |
| `hasResults` | `book-a-flight-search-flights` | boolean | Gateway flag |
| `searchAttempted` | `book-a-flight-search-flights` | boolean | Shows empty-state alert on retry |
| `selectedFlightId` | `book-a-flight-select` | string | Chosen `flightNumber` |
| `selectedFlight` | `book-a-flight-select` | object | Full chosen flight record |
| `passengers` | `book-a-flight-passengers` | array | `[{ fullName, documentNumber, email }]` |
| `contactEmail` | `book-a-flight-passengers` | string | Primary booking contact email |
| `pricing` | `book-a-flight-calculate-price` | object | `{ baseFarePerPassenger, passengerCount, subtotal, taxes, serviceFee, total, currency }` |
| `payment` | `book-a-flight-payment` | object | `{ cardholderName, cardLast4, expiry, confirmed }` |
| `bookingReference` | `book-a-flight-issue-booking` | string | Issued PNR code (`BAF-XXXXXX`) |
| `bookingStatus` | `book-a-flight-issue-booking` | string | `CONFIRMED` |
| `issuedAt` | `book-a-flight-issue-booking` | string | ISO-8601 UTC timestamp |
