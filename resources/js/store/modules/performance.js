import {SET_PERFORMANCE_DATA} from '../mutations';

const state = {
  data: ''
};

const getters = {
  getPerformance: state => {
    return state.data
  }
};

const mutations = {
  [SET_PERFORMANCE_DATA](state, data) {

    let old = data.rootGetters['input/old'];
    let performance = data.data ? data.data : {};

    data = old('performance', performance);

    data.title = {
      necessary: data.title ? data.title.necessary : false,
      id: data.title ? data.title.id : null,
    };

    data.run_time = {
      minutes: data.run_time ? data.run_time.minutes : null,
      seconds: data.run_time ? data.run_time.seconds : null,
    };
    console.log('storedata', data);
    data.accommodation = {
      necessary: data.accommodation ? data.accommodation.necessary : false,
      can_entry: data.accommodation ? data.accommodation.can_entry : null,
      cant_entry: data.accommodation ? data.accommodation.cant_entry : null,
    };

    data.props = {
      necessary: data.props ? data.props.necessary : false,
      description: data.props ? data.props.description : null,
      set_up: {
        minutes: data.props && data.props.set_up ? data.props.set_up.minutes : null,
        seconds: data.props && data.props.set_up ? data.props.set_up.seconds : null,
      },
      down: {
        minutes: data.props && data.props.down ? data.props.down.minutes : null,
        seconds: data.props && data.props.down ? data.props.down.seconds : null,
      }
    };
    data.category = 1;
    data.division = 1;
    data.extra_time = 0;

    state.data = data;
  }
};

const actions = {
  setPerformance({commit, rootGetters}, data) {
    commit(SET_PERFORMANCE_DATA, {data, rootGetters})
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};
