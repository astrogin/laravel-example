import {SET_STUDENT_DATA} from '../mutations';

const state = {
  data: ''
};

const getters = {
  getStudent: state => {
    return state.data
  }
};

const mutations = {
  [SET_STUDENT_DATA](state, data) {

    let old = data.rootGetters['input/old'];
    let student = data.data ? data.data : {};

    state.data = old('student', student);
  }
};

const actions = {
  setStudent({commit, rootGetters}, data) {
    commit(SET_STUDENT_DATA, {data, rootGetters})
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};
