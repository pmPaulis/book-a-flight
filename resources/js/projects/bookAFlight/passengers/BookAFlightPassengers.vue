<template>
  <div class="card shadow-sm border-0">
    <div
      class="card-header bg-primary text-white d-flex justify-content-between align-items-center"
    >
      <h5 class="mb-0">
        Passenger Details
      </h5>
      <span class="badge badge-light">
        {{ passengers.length }} {{ passengers.length === 1 ? 'Traveler' : 'Travelers' }}
      </span>
    </div>
    <div class="card-body">
      <div class="mb-4">
        <label
          for="baf-contact-email"
          class="form-label font-weight-bold"
        >
          Primary Booking Contact Email
        </label>
        <input
          id="baf-contact-email"
          type="email"
          class="form-control"
          placeholder="traveler@example.com"
          :value="contactEmail"
          @input="updateContactEmail($event.target.value)"
        >
      </div>

      <div
        v-for="(passenger, index) in passengers"
        :key="index"
        class="border rounded p-3 mb-3 bg-light"
      >
        <h6 class="mb-3">
          Passenger {{ index + 1 }}
        </h6>
        <div class="row">
          <div class="col-md-4 mb-2">
            <label
              :for="`baf-name-${index}`"
              class="form-label small font-weight-bold"
            >
              Full Name
            </label>
            <input
              :id="`baf-name-${index}`"
              type="text"
              class="form-control"
              placeholder="As shown on ID"
              :value="passenger.fullName"
              @input="updatePassenger(index, 'fullName', $event.target.value)"
            >
          </div>
          <div class="col-md-4 mb-2">
            <label
              :for="`baf-doc-${index}`"
              class="form-label small font-weight-bold"
            >
              ID / Passport Number
            </label>
            <input
              :id="`baf-doc-${index}`"
              type="text"
              class="form-control"
              placeholder="P12345678"
              :value="passenger.documentNumber"
              @input="updatePassenger(index, 'documentNumber', $event.target.value)"
            >
          </div>
          <div class="col-md-4 mb-2">
            <label
              :for="`baf-email-${index}`"
              class="form-label small font-weight-bold"
            >
              Email
            </label>
            <input
              :id="`baf-email-${index}`"
              type="email"
              class="form-control"
              placeholder="passenger@example.com"
              :value="passenger.email"
              @input="updatePassenger(index, 'email', $event.target.value)"
            >
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BookAFlightPassengers',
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
    passengerCount() {
      return Math.max(1, Number(this.source.passengerCount) || 1);
    },
    contactEmail() {
      return this.source.contactEmail || '';
    },
    passengers() {
      const existing = Array.isArray(this.source.passengers) ? this.source.passengers : [];
      const rows = [];
      for (let i = 0; i < this.passengerCount; i += 1) {
        const current = existing[i] || {};
        rows.push({
          fullName: current.fullName || '',
          documentNumber: current.documentNumber || '',
          email: current.email || '',
        });
      }
      return rows;
    },
  },
  created() {
    const existing = this.source.passengers;
    if (!Array.isArray(existing) || existing.length !== this.passengerCount) {
      this.$emit('input', {
        ...this.source,
        passengers: this.passengers,
      });
    }
  },
  methods: {
    updateContactEmail(val) {
      this.$emit('input', {
        ...this.source,
        contactEmail: val,
        passengers: this.passengers,
      });
    },
    updatePassenger(index, field, val) {
      const nextPassengers = this.passengers.map((p, idx) => (
        idx === index ? { ...p, [field]: val } : { ...p }
      ));
      this.$emit('input', {
        ...this.source,
        passengers: nextPassengers,
      });
    },
  },
};
</script>
