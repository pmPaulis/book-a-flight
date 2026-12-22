import BookAFlightPassengers from './BookAFlightPassengers.vue';

const createRender = (args) => ({
  components: { BookAFlightPassengers },
  data() {
    return {
      formData: { ...(args.value || {}) },
    };
  },
  template: '<BookAFlightPassengers v-model="formData" />',
});

export default {
  title: 'Projects/BookAFlight/Passengers',
  component: BookAFlightPassengers,
  tags: ['autodocs'],
  render: createRender,
};

export const MultiPassengerFilled = {
  args: {
    value: {
      passengerCount: 2,
      contactEmail: 'claudia@example.com',
      passengers: [
        {
          fullName: 'Claudia Iriarte',
          documentNumber: 'P98765432',
          email: 'claudia@example.com',
        },
        {
          fullName: 'Alex Rivera',
          documentNumber: 'P12345678',
          email: 'alex@example.com',
        },
      ],
    },
  },
};

export const SinglePassengerEmpty = {
  args: {
    value: {
      passengerCount: 1,
    },
  },
};
