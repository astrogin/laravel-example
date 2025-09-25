import {SET_ADDRESS_DATA} from '../mutations';

const state = {
  data: ''
};

const getters = {
  getAddress: state => {
    return state.data
  }
};

const mutations = {
  [SET_ADDRESS_DATA](state, data) {
    if (data.address) {
      state.data = {
        address: data.address.city.name,
        city: data.address.city.name,
        country: data.address.country.name,
        full_address: data.address.address,
        lat: data.address.lat,
        lng: data.address.lng,
        zip: data.address.zip.name
      };
    } else {
      state.data = {
        address: '',
        city: '',
        country: '',
        full_address: '',
        lat: '',
        lng: '',
        zip: ''
      };
    }

  }
};

const actions = {
  setAddress({commit}, data) {
    if (data) {
      commit(SET_ADDRESS_DATA, data)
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
