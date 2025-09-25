import {SET_USER} from '../mutations';

const state = {
  user: {},
  roles: {
    admin: 'admin',
    user: 'user',
  }
};

const getters = {
  isAdmin: (state) => {
    let result = false;
    if (Object.keys(state.user).length && state.user.roles.length) {
      state.user.roles.forEach(function (role) {
        if (role.name === state.roles.admin) {
          result = true;
        }
      })
    }
    return result;
  },
  isUser: (state) => {
    let result = false;
    if (Object.keys(state.user).length && state.user.roles.length) {
      state.user.roles.forEach(function (role) {
        if (role.name === state.roles.user) {
          result = true;
        }
      })
    }
    return result;
  },
};

const mutations = {
  [SET_USER](state, user) {
    state.user = user;
  },
};

const actions = {
  setUser({commit}, user) {
    if (user) {
      commit(SET_USER, JSON.parse(user));
    }
  }
};

export default {
  namespaced: true,
  state,
  mutations,
  getters,
  actions,
}