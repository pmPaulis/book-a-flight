import BookAFlightPayment from './BookAFlightPayment.vue';

const createRender = (args) => ({
  components: { BookAFlightPayment },
  data() {
    return {
      formData: { ...(args.value || {}) },
    };
  },
  template: '<BookAFlightPayment v-model="formData" />',
});

export default {
  title: 'Projects/BookAFlight/Payment',
  component: BookAFlightPayment,
  tags: ['autodocs'],
  render: createRender,
};

export const EmptyPayment = {
  args: {
    value: {},
  },
};

export const ReadyToConfirm = {
  args: {
    value: {
      selectedFlight: {
        flightNumber: 'PM-101',
        airline: 'ProcessAir',
        origin: 'JFK',
        destination: 'LAX',
        departureDate: '2026-12-28',
        departureTime: '08:30',
        arrivalTime: '11:45',
      },
      pricing: {
        baseFarePerPassenger: 249,
        passengerCount: 2,
        subtotal: 498,
        taxes: 59.76,
        serviceFee: 30,
        total: 587.76,
        currency: 'USD',
      },
      payment: {
        cardholderName: 'Claudia Iriarte',
        cardLast4: '4242',
        expiry: '12/28',
        confirmed: true,
      },
    },
  },
};
