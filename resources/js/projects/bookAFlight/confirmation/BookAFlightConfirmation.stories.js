import BookAFlightConfirmation from './BookAFlightConfirmation.vue';

const createRender = (args) => ({
  components: { BookAFlightConfirmation },
  data() {
    return {
      formData: { ...(args.value || {}) },
    };
  },
  template: '<BookAFlightConfirmation :value="formData" />',
});

export default {
  title: 'Projects/BookAFlight/Confirmation',
  component: BookAFlightConfirmation,
  tags: ['autodocs'],
  render: createRender,
};

export const ConfirmedBooking = {
  args: {
    value: {
      bookingReference: 'BAF-8F2A1C',
      bookingStatus: 'CONFIRMED',
      issuedAt: '2026-12-22T19:55:00Z',
      selectedFlight: {
        flightNumber: 'PM-101',
        airline: 'ProcessAir',
        origin: 'JFK',
        destination: 'LAX',
        departureDate: '2026-12-28',
        departureTime: '08:30',
        arrivalTime: '11:45',
      },
      passengers: [
        { fullName: 'Claudia Iriarte', documentNumber: 'P98765432' },
        { fullName: 'Alex Rivera', documentNumber: 'P12345678' },
      ],
      pricing: {
        total: 587.76,
        currency: 'USD',
      },
    },
  },
};

export const PendingEmpty = {
  args: {
    value: {},
  },
};
