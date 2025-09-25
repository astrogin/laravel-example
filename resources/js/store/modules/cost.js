import {SET_COSTS} from '../mutations';

const state = {
  data: ''
};

const getters = {
  getCosts: state => {
    return state.data
  }
};

const mutations = {
  [SET_COSTS](state, data) {
    let old = data.rootGetters['input/old'];
    let cost = data.data;
    state.data = {
      regional: old('regional', cost.regional),
      final: old('final', cost.final),
    };
  }
};

const actions = {
  setCosts({commit, rootGetters}, data) {
    commit(SET_COSTS, {data, rootGetters})
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};
