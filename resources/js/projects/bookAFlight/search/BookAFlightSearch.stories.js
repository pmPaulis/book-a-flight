import BookAFlightSearch from './BookAFlightSearch.vue';

const createRender = (args) => ({
  components: { BookAFlightSearch },
  data() {
    return {
      formData: { ...(args.value || {}) },
    };
  },
  template: '<BookAFlightSearch v-model="formData" />',
});

export default {
  title: 'Projects/BookAFlight/Search',
  component: BookAFlightSearch,
  tags: ['autodocs'],
  render: createRender,
};

export const EmptyStart = {
  args: {
    value: {},
  },
};

export const HappyPath = {
  args: {
    value: {
      origin: 'JFK',
      destination: 'LAX',
      departureDate: '2026-12-28',
      cabinClass: 'economy',
      passengerCount: 2,
    },
  },
};

export const NoResultsRetry = {
  args: {
    value: {
      origin: 'MIA',
      destination: 'LHR',
      departureDate: '2026-12-28',
      cabinClass: 'first',
      passengerCount: 2,
      searchAttempted: true,
      hasResults: false,
    },
  },
};

export const SameAirportError = {
  args: {
    value: {
      origin: 'JFK',
      destination: 'JFK',
      departureDate: '2026-12-28',
      cabinClass: 'economy',
      passengerCount: 1,
    },
  },
};
