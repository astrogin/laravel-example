import {SET_STUDIO_DATA} from '../mutations';

const state = {
  data: {}
};

const getters = {
  getStudio: state => {
    return state.data
  }
};

const mutations = {
  [SET_STUDIO_DATA](state, data) {

    let old = data.rootGetters['input/old'];
    let studio = data.data;

    if (studio) {
      let voucher = old('voucher', studio.voucher);

      let rebate = old('rebate', studio.rebate);

      let freeEntry = old('free_entry', studio.free_entry);
      let certificates = old('certificates', studio.certificates);

      state.data = {
        music_locked: old('music_locked', studio.music_locked),
        payment_locked: old('payment_locked', studio.payment_locked),
        studio_locked: old('studio_locked', studio.user.banned),
        name: old('studio_name', studio.name),
        email: old('studio_email', studio.email),
        letter_code: old('studio_letter_code', studio.letter_code),
        critiques_file_link: old('critiques_link', studio.critiques_file_link),
        staff: old('staff', studio.staff),
        local_address: old('main_studio_address', getAddress(studio.local_address.address)),
        delivery_address: old('teacher_packet_address', getAddress(studio.delivery_address.address)),
        contacts: old('contacts', studio.contacts),
        certificates: certificates,
        voucher: voucher,
        rebate: rebate,
        free_entry: freeEntry,
        media_fee: old('media_fee_opt_in', studio.media_fee),
        voucher_id: voucher && voucher.description ? voucher.description.id : '',
        voucher_amount: voucher && voucher.amount ? voucher.amount : '',
        voucher_expired_date: voucher && voucher.expired_date ? voucher.expired_date : '',
      };

      function getAddress(address) {
        return {
          address: address ? address.city.name : '',
          city: address ? address.city.name : '',
          country: address ? address.country.name : '',
          full_address: address ? address.address : '',
          lat: address ? address.lat : '',
          lng: address ? address.lng : '',
          zip: address ? address.zip.name : '',
        }
      }

    } else {

      let voucher = old('voucher');

      let rebate = old('rebate');

      let freeEntry = old('free_entry');
      let certificates = old('certificates');

      state.data = {
        music_locked: old('music_locked'),
        payment_locked: old('payment_locked'),
        studio_locked: old('studio_locked'),
        name: old('studio_name'),
        email: old('studio_email'),
        letter_code: old('studio_letter_code'),
        critiques_file_link: old('critiques_link'),
        staff: old('staff', []),
        local_address: old('main_studio_address', {}),
        delivery_address: old('teacher_packet_address', {}),
        contacts: old('contacts', []),
        certificates: certificates,
        free_entry: freeEntry,
        media_fee: old('media_fee_opt_in'),

        voucher_id: voucher && voucher.description ? voucher.description.id : '',
        voucher_amount: voucher && voucher.amount ? voucher.amount : '',
        voucher_expired_date: voucher && voucher.expired_date ? voucher.expired_date : '',

        rebate_minimum_to_apply: rebate && rebate.description ? rebate.description.minimum_to_apply : '',
        rebate_amount: rebate && rebate.amount ? rebate.amount : '',
        rebate_expired_date: rebate && rebate.expired_date ? rebate.expired_date : '',
      };
    }

    console.log('studio store', state.data);
  },
};

const actions = {
  setStudio({commit, rootGetters}, data) {
    commit(SET_STUDIO_DATA, {data, rootGetters});
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions,
};
