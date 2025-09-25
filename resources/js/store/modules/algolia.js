const state = {
  credentials: {
    appId: 'plN05CGFWLYP',
    apiKey: '7ca8a6bf452ba7bdf82072620ce47a1b',
  }
};

const getters = {
  getCredentials: state => {
    return state.credentials
  }
};

export default {
  namespaced: true,
  state,
  getters,
};
