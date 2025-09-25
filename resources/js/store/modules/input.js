import {SET_OLD_INPUT} from '../mutations';

const state = {
  input: {}
};

const getters = {
  getInput: state => {
    return state.input
  },
  old: state => (key, defaultValue) => {

    if (state.input[key]) {
      return state.input[key];
    }

    if (defaultValue) {
      return defaultValue;
    }

    return '';
  }
};

const mutations = {
  [SET_OLD_INPUT](state, input) {
    state.input = input;
  }
};

const actions = {
  init({commit}, input) {
    if (input) {
      commit(SET_OLD_INPUT, input)
    }
  },
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};