import {SET_VALIDATION_ERRORS, CLEAN_ERROR} from '../mutations';

const state = {
  errors: {}
};

const getters = {
  getErrors: state => {
    return state.errors
  }
};

const mutations = {
  [SET_VALIDATION_ERRORS](state, errors) {
    state.errors = errors;
  },
  [CLEAN_ERROR](state, keys) {
    keys.forEach(function (value) {
      if (state.errors[value]) {
        delete state.errors[value];
      }
    });
  }
};

const actions = {
  init({commit}, errors) {
    if (errors) {
      commit(SET_VALIDATION_ERRORS, errors)
    }
  },
  clean({commit}, keys) {
    if (Array.isArray(keys) && keys.length) {
      commit(CLEAN_ERROR, keys)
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