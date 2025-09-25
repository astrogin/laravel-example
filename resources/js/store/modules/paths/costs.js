const state = {
  baseAdmin: '/admin',
};

const getters = {
  updateCosts: (state) => {
    return `${state.baseAdmin}/costs`;
  },
};

export default {
  namespaced: true,
  state,
  getters,
};
