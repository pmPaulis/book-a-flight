<template>
  <div class="card shadow-sm border-0">
    <div
      class="card-header bg-primary text-white d-flex justify-content-between align-items-center"
    >
      <h5 class="mb-0">
        Select a Flight
      </h5>
      <span class="badge badge-light">
        {{ routeSummary }}
      </span>
    </div>
    <div class="card-body">
      <div
        v-if="flights.length === 0"
        class="alert alert-info mb-0"
      >
        No flights available to select.
      </div>

      <div
        v-else
        class="list-group"
      >
        <button
          v-for="flight in flights"
          :key="flight.flightNumber"
          type="button"
          class="list-group-item list-group-item-action mb-2 border rounded"
          :class="{ active: selectedFlightId === flight.flightNumber }"
          @click="selectFlight(flight)"
        >
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <strong>{{ flight.airline }}</strong>
              <span class="ml-2 text-uppercase">{{ flight.flightNumber }}</span>
              <div class="small">
                {{ flight.origin }} {{ flight.departureTime }}
                &rarr; {{ flight.destination }} {{ flight.arrivalTime }}
                ({{ formatDuration(flight.durationMinutes) }})
              </div>
              <div class="small">
                Cabin: {{ formatCabin(flight.cabinClass) }}
                &middot; {{ flight.seatsAvailable }} seats left
              </div>
            </div>
            <div class="text-right">
              <div class="h5 mb-0">
                {{ flight.currency || 'USD' }} {{ Number(flight.baseFare || 0).toFixed(2) }}
              </div>
              <div class="small">
                per passenger
              </div>
            </div>
          </div>
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BookAFlightSelect',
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
    flights() {
      return Array.isArray(this.source.searchResults) ? this.source.searchResults : [];
    },
    selectedFlightId() {
      return this.source.selectedFlightId || '';
    },
    routeSummary() {
      const origin = this.source.origin || '---';
      const destination = this.source.destination || '---';
      const date = this.source.departureDate || '';
      return `${origin} → ${destination}${date ? ` · ${date}` : ''}`;
    },
  },
  methods: {
    selectFlight(flight) {
      this.$emit('input', {
        ...this.source,
        selectedFlightId: flight.flightNumber,
        selectedFlight: { ...flight },
      });
    },
    formatDuration(minutes) {
      const total = Number(minutes) || 0;
      const hours = Math.floor(total / 60);
      const mins = total % 60;
      return `${hours}h ${mins}m`;
    },
    formatCabin(cabin) {
      return String(cabin || 'economy').replace(/_/g, ' ');
    },
  },
};
</script>
