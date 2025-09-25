import {SET_EVENT_DATA} from '../mutations';

const state = {
  data: ''
};

const getters = {
  getEvent: state => {
    return state.data
  }
};

const mutations = {
  [SET_EVENT_DATA](state, data) {

    let old = data.rootGetters['input/old'];
    let event = data.data ? data.data : {};

    state.data = old('event', event);

    state.data.event_address = old('event_address', getAddress(event.event_address));

    function getAddress(address) {

      if (!address) {
        return {};
      }

      return {
        id: address ? address.id : null,
        address: address ? address.address : '',
        city: address ? address.city.name : '',
        country: address ? address.country.name : '',
        full_address: address ? address.full_address : '',
        lat: address ? address.lat : '',
        lng: address ? address.lng : '',
        zip: address ? address.zip.name : '',
      }
    }
  }
};

const actions = {
  setEvent({commit, rootGetters}, data) {
    commit(SET_EVENT_DATA, {data, rootGetters})
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};
