import {SET_TEMPLATE_DATA} from '../mutations';

const state = {
  data: {}
};

const getters = {
  getData: state => {
    return state.data
  }
};

const mutations = {
  [SET_TEMPLATE_DATA](state, data) {
    let old = data.rootGetters['input/old'];
    let template = data.data;
    if (template) {
      state.data = {
        template: old('template', template.template),
        name: old('name', template.name),
        subject: old('subject', template.subject),
        description: old('description', template.description),
        sender_name: old('sender_name', template.sender_name),
        sender_address: old('sender_address', template.sender_address),
        bcc_address: old('bcc_address', template.bcc_address),
        recipient_addresses: old('recipient_addresses', template.recipient_addresses)
      };
    } else {
      state.data = {
        template: old('template', ''),
        name: old('name', ''),
        subject: old('subject', ''),
        description: old('description', ''),
        sender_name: old('sender_name', ''),
        sender_address: old('sender_address', ''),
        bcc_address: old('bcc_address', ''),
        recipient_addresses: old('recipient_addresses', [])
      };
    }
  }
};

const actions = {
  setTemplate({commit, rootGetters}, data) {
    commit(SET_TEMPLATE_DATA, {data, rootGetters})
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};
