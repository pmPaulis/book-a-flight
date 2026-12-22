<template>
  <div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">
        Review &amp; Payment
      </h5>
    </div>
    <div class="card-body">
      <div class="row mb-4">
        <div class="col-md-6">
          <h6 class="font-weight-bold">
            Selected Flight
          </h6>
          <p class="mb-1">
            <strong>{{ flight.airline || '---' }}</strong> ({{ flight.flightNumber || '---' }})
          </p>
          <p class="mb-0 text-muted small">
            {{ flight.origin || '---' }} {{ flight.departureTime || '' }}
            &rarr; {{ flight.destination || '---' }} {{ flight.arrivalTime || '' }}
            &middot; {{ flight.departureDate || '' }}
          </p>
        </div>
        <div class="col-md-6">
          <h6 class="font-weight-bold">
            Price Breakdown
          </h6>
          <ul class="list-unstyled small mb-0">
            <li class="d-flex justify-content-between">
              <span>
                Base Fare ({{ pricing.passengerCount }}
                &times; {{ formatMoney(pricing.baseFarePerPassenger) }})
              </span>
              <span>{{ formatMoney(pricing.subtotal) }}</span>
            </li>
            <li class="d-flex justify-content-between">
              <span>Taxes (12%)</span>
              <span>{{ formatMoney(pricing.taxes) }}</span>
            </li>
            <li class="d-flex justify-content-between">
              <span>Service Fee</span>
              <span>{{ formatMoney(pricing.serviceFee) }}</span>
            </li>
            <li class="d-flex justify-content-between font-weight-bold border-top pt-1 mt-1">
              <span>Total</span>
              <span>{{ formatMoney(pricing.total) }}</span>
            </li>
          </ul>
        </div>
      </div>

      <hr>

      <h6 class="font-weight-bold mb-3">
        Simulated Card Payment
      </h6>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label
            for="baf-cardholder"
            class="form-label small font-weight-bold"
          >
            Cardholder Name
          </label>
          <input
            id="baf-cardholder"
            type="text"
            class="form-control"
            placeholder="Jane Doe"
            :value="payment.cardholderName"
            @input="updatePayment('cardholderName', $event.target.value)"
          >
        </div>
        <div class="col-md-3 mb-3">
          <label
            for="baf-card-last4"
            class="form-label small font-weight-bold"
          >
            Card Last 4 Digits
          </label>
          <input
            id="baf-card-last4"
            type="text"
            maxlength="4"
            class="form-control"
            placeholder="4242"
            :value="payment.cardLast4"
            @input="updatePayment('cardLast4', $event.target.value)"
          >
        </div>
        <div class="col-md-3 mb-3">
          <label
            for="baf-expiry"
            class="form-label small font-weight-bold"
          >
            Expiry (MM/YY)
          </label>
          <input
            id="baf-expiry"
            type="text"
            maxlength="5"
            class="form-control"
            placeholder="12/28"
            :value="payment.expiry"
            @input="updatePayment('expiry', $event.target.value)"
          >
        </div>
      </div>

      <div class="form-check">
        <input
          id="baf-confirm-payment"
          type="checkbox"
          class="form-check-input"
          :checked="payment.confirmed"
          @change="updatePayment('confirmed', $event.target.checked)"
        >
        <label
          for="baf-confirm-payment"
          class="form-check-label"
        >
          I authorize this simulated payment of {{ formatMoney(pricing.total) }}.
        </label>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BookAFlightPayment',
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
    flight() {
      return this.source.selectedFlight && typeof this.source.selectedFlight === 'object'
        ? this.source.selectedFlight
        : {};
    },
    pricing() {
      const p = this.source.pricing && typeof this.source.pricing === 'object'
        ? this.source.pricing
        : {};
      return {
        baseFarePerPassenger: Number(p.baseFarePerPassenger) || 0,
        passengerCount: Number(p.passengerCount) || 1,
        subtotal: Number(p.subtotal) || 0,
        taxes: Number(p.taxes) || 0,
        serviceFee: Number(p.serviceFee) || 0,
        total: Number(p.total) || 0,
        currency: p.currency || 'USD',
      };
    },
    payment() {
      const pay = this.source.payment && typeof this.source.payment === 'object'
        ? this.source.payment
        : {};
      return {
        cardholderName: pay.cardholderName || '',
        cardLast4: pay.cardLast4 || '',
        expiry: pay.expiry || '',
        confirmed: Boolean(pay.confirmed),
      };
    },
  },
  methods: {
    formatMoney(amount) {
      return `${this.pricing.currency} ${Number(amount || 0).toFixed(2)}`;
    },
    updatePayment(field, val) {
      this.$emit('input', {
        ...this.source,
        payment: {
          ...this.payment,
          [field]: val,
        },
      });
    },
  },
};
</script>
