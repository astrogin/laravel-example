import {SET_CSRF} from '../mutations';

const state = {
  key: ''
};

const getters = {
  getCSRF: state => {
    return state.key
  }
};

const mutations = {
  [SET_CSRF](state, csrf) {
    state.key = csrf;
  }
};

const actions = {
  init({commit}, key) {
    if (key) {
      commit(SET_CSRF, key)
    }
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};
