<template>
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">
        Search One-Way Flights
      </h5>
    </div>
    <div class="card-body">
      <div
        v-if="showNoResultsAlert"
        class="alert alert-warning"
        role="alert"
      >
        No matching flights were found for your previous search.
        Please adjust the route, date, or cabin class and try again.
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label
            for="baf-origin"
            class="form-label font-weight-bold"
          >
            Origin Airport
          </label>
          <select
            id="baf-origin"
            :value="localForm.origin"
            class="form-control"
            @change="updateField('origin', $event.target.value)"
          >
            <option
              v-for="airport in airports"
              :key="airport.code"
              :value="airport.code"
            >
              {{ airport.code }} — {{ airport.city }}
            </option>
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label
            for="baf-destination"
            class="form-label font-weight-bold"
          >
            Destination Airport
          </label>
          <select
            id="baf-destination"
            :value="localForm.destination"
            class="form-control"
            @change="updateField('destination', $event.target.value)"
          >
            <option
              v-for="airport in airports"
              :key="airport.code"
              :value="airport.code"
            >
              {{ airport.code }} — {{ airport.city }}
            </option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-4 mb-3">
          <label
            for="baf-date"
            class="form-label font-weight-bold"
          >
            Departure Date
          </label>
          <input
            id="baf-date"
            type="date"
            class="form-control"
            :value="localForm.departureDate"
            @input="updateField('departureDate', $event.target.value)"
          >
        </div>

        <div class="col-md-4 mb-3">
          <label
            for="baf-cabin"
            class="form-label font-weight-bold"
          >
            Cabin Class
          </label>
          <select
            id="baf-cabin"
            :value="localForm.cabinClass"
            class="form-control"
            @change="updateField('cabinClass', $event.target.value)"
          >
            <option
              v-for="cabin in cabinClasses"
              :key="cabin.value"
              :value="cabin.value"
            >
              {{ cabin.label }}
            </option>
          </select>
        </div>

        <div class="col-md-4 mb-3">
          <label
            for="baf-passengers"
            class="form-label font-weight-bold"
          >
            Passengers
          </label>
          <input
            id="baf-passengers"
            type="number"
            min="1"
            max="9"
            class="form-control"
            :value="localForm.passengerCount"
            @input="updateField('passengerCount', Number($event.target.value) || 1)"
          >
        </div>
      </div>

      <div
        v-if="sameAirportError"
        class="alert alert-danger mb-0"
        role="alert"
      >
        Origin and destination airports must be different.
      </div>
    </div>
  </div>
</template>

<script>
const AIRPORTS = [
  { code: 'JFK', city: 'New York (JFK)' },
  { code: 'LAX', city: 'Los Angeles (LAX)' },
  { code: 'MIA', city: 'Miami (MIA)' },
  { code: 'ORD', city: 'Chicago (ORD)' },
  { code: 'SFO', city: 'San Francisco (SFO)' },
  { code: 'LHR', city: 'London Heathrow (LHR)' },
];

const CABIN_CLASSES = [
  { value: 'economy', label: 'Economy' },
  { value: 'premium_economy', label: 'Premium Economy' },
  { value: 'business', label: 'Business' },
  { value: 'first', label: 'First Class' },
];

export default {
  name: 'BookAFlightSearch',
  props: {
    value: {
      type: Object,
      default: () => ({}),
    },
  },
  data() {
    return {
      airports: AIRPORTS,
      cabinClasses: CABIN_CLASSES,
    };
  },
  computed: {
    source() {
      return this.value && typeof this.value === 'object' ? this.value : {};
    },
    localForm() {
      return {
        origin: this.source.origin || 'JFK',
        destination: this.source.destination || 'LAX',
        departureDate: this.source.departureDate || '2026-12-28',
        cabinClass: this.source.cabinClass || 'economy',
        passengerCount: Number(this.source.passengerCount) || 1,
      };
    },
    showNoResultsAlert() {
      return Boolean(this.source.searchAttempted) && this.source.hasResults === false;
    },
    sameAirportError() {
      return this.localForm.origin === this.localForm.destination;
    },
  },
  created() {
    const missingDefaults = Object.keys(this.localForm)
      .some((field) => this.source[field] === undefined || this.source[field] === '');
    if (missingDefaults) {
      this.$emit('input', { ...this.source, ...this.localForm });
    }
  },
  methods: {
    updateField(field, val) {
      this.$emit('input', {
        ...this.source,
        ...this.localForm,
        [field]: val,
      });
    },
  },
};
</script>
