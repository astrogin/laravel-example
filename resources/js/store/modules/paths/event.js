const state = {
  baseAdmin: '/admin',
  baseUser: '/user',
};

const getters = {
  editEvent: (state) => (event) => {
    return `${state.baseAdmin}/events/${event}`;
  },
  updateEvent: (state) => (event) => {
    return `${state.baseAdmin}/events/${event}`;
  },
  createEvent: (state) => {
    return `${state.baseAdmin}/events`;
  },
  reservePerformances: (state) => (event) => {
    return `${state.baseUser}/events/${event}/reserve`;
  },
  createPerformances: (state) => (event) => {
    return `${state.baseUser}/events/${event}/performances/create`;
  },

  storePerformance: (state, getters, rootState, rootGetters) => (event) => {
    if (rootGetters['user/isAdmin']) {
      return getters.adminStorePerformance(event);
    }
    return getters.userStorePerformance(event);
  },
  adminStorePerformance: (state) => (event) => {
    return `${state.baseAdmin}/events/${event}/performances`;
  },
  userStorePerformance: (state) => (event) => {
    return `${state.baseUser}/events/${event}/performances`;
  },

  updatePerformance: (state, getters, rootState, rootGetters) => (performance) => {
    if (rootGetters['user/isAdmin']) {
      return getters.adminUpdatePerformance(performance);
    }
    return getters.userUpdatePerformance(performance);
  },
  adminUpdatePerformance: (state) => (performance) => {
    return `${state.baseAdmin}/performances/${performance}`;
  },
  userUpdatePerformance: (state) => (performance) => {
    return `${state.baseUser}/performances/${performance}`;
  },

  showPerformances: (state) => (performance) => {
    return `${state.baseUser}/performances/${performance}/edit`;
  },
};

export default {
  namespaced: true,
  state,
  getters,
};
