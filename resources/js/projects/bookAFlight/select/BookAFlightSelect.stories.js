import BookAFlightSelect from './BookAFlightSelect.vue';

const SAMPLE_FLIGHTS = [
  {
    flightNumber: 'PM-101',
    airline: 'ProcessAir',
    origin: 'JFK',
    destination: 'LAX',
    departureDate: '2026-12-28',
    departureTime: '08:30',
    arrivalTime: '11:45',
    durationMinutes: 375,
    cabinClass: 'economy',
    baseFare: 249,
    seatsAvailable: 14,
    currency: 'USD',
  },
  {
    flightNumber: 'PM-102',
    airline: 'ProcessAir',
    origin: 'JFK',
    destination: 'LAX',
    departureDate: '2026-12-28',
    departureTime: '13:15',
    arrivalTime: '16:35',
    durationMinutes: 380,
    cabinClass: 'economy',
    baseFare: 279,
    seatsAvailable: 9,
    currency: 'USD',
  },
];

const createRender = (args) => ({
  components: { BookAFlightSelect },
  data() {
    return {
      formData: { ...(args.value || {}) },
    };
  },
  template: '<BookAFlightSelect v-model="formData" />',
});

export default {
  title: 'Projects/BookAFlight/Select',
  component: BookAFlightSelect,
  tags: ['autodocs'],
  render: createRender,
};

export const EmptyResults = {
  args: {
    value: {
      origin: 'JFK',
      destination: 'LAX',
      departureDate: '2026-12-28',
      searchResults: [],
    },
  },
};

export const FlightSelected = {
  args: {
    value: {
      origin: 'JFK',
      destination: 'LAX',
      departureDate: '2026-12-28',
      selectedFlightId: 'PM-101',
      selectedFlight: SAMPLE_FLIGHTS[0],
      searchResults: SAMPLE_FLIGHTS,
    },
  },
};

export const UnselectedResults = {
  args: {
    value: {
      origin: 'JFK',
      destination: 'LAX',
      departureDate: '2026-12-28',
      searchResults: SAMPLE_FLIGHTS,
    },
  },
};
