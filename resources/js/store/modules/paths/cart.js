const state = {
  baseAdmin: '/admin',
  baseUser: '/user',
};

const getters = {
  pay: (state) => {
    return `${state.baseUser}/cart/pay`;
  },
};

export default {
  namespaced: true,
  state,
  getters,
};
