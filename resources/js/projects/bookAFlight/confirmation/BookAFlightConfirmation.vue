<template>
  <div class="card shadow-sm border-0">
    <div
      class="card-header bg-success text-white d-flex justify-content-between align-items-center"
    >
      <h5 class="mb-0">
        Booking Confirmed
      </h5>
      <span class="badge badge-light text-dark">
        {{ bookingReference }}
      </span>
    </div>
    <div class="card-body">
      <p class="lead mb-3">
        Your one-way flight is booked. Confirmation reference:
        <strong>{{ bookingReference }}</strong>
      </p>

      <div class="row mb-3">
        <div class="col-md-6">
          <h6 class="font-weight-bold">
            Flight Itinerary
          </h6>
          <p class="mb-1">
            {{ flight.airline || '---' }} &middot; {{ flight.flightNumber || '---' }}
          </p>
          <p class="mb-0 text-muted small">
            {{ flight.origin || '---' }} {{ flight.departureTime || '' }}
            &rarr; {{ flight.destination || '---' }} {{ flight.arrivalTime || '' }}
            ({{ flight.departureDate || '' }})
          </p>
        </div>
        <div class="col-md-6">
          <h6 class="font-weight-bold">
            Payment Summary
          </h6>
          <p class="mb-1">
            Total Paid: <strong>{{ currency }} {{ totalPaid }}</strong>
          </p>
          <p class="mb-0 text-muted small">
            Issued at: {{ issuedAt }}
          </p>
        </div>
      </div>

      <h6 class="font-weight-bold">
        Passengers
      </h6>
      <ul class="list-group list-group-flush">
        <li
          v-for="(passenger, index) in passengers"
          :key="index"
          class="list-group-item px-0 d-flex justify-content-between"
        >
          <span>{{ passenger.fullName || `Passenger ${index + 1}` }}</span>
          <span class="text-muted small">{{ passenger.documentNumber || '---' }}</span>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BookAFlightConfirmation',
  props: {
    value: {
      type: Object,
      default: () => ({}),
    },
  },
  computed: {
    source() {
      return this.value && typeof this.value === 'object' ? this.value : {};
    },
    bookingReference() {
      return this.source.bookingReference || 'PENDING';
    },
    issuedAt() {
      return this.source.issuedAt || '---';
    },
    flight() {
      return this.source.selectedFlight && typeof this.source.selectedFlight === 'object'
        ? this.source.selectedFlight
        : {};
    },
    passengers() {
      return Array.isArray(this.source.passengers) ? this.source.passengers : [];
    },
    currency() {
      return (this.source.pricing && this.source.pricing.currency) || 'USD';
    },
    totalPaid() {
      const total = this.source.pricing && this.source.pricing.total;
      return Number(total || 0).toFixed(2);
    },
  },
};
</script>
