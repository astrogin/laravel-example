import Vue from 'vue';
import Vuex from 'vuex';

import user from './modules/user';
import csrf from './modules/csrf';
import error from './modules/error';
import input from './modules/input';
import algolia from './modules/algolia';
import student from './modules/student';
import paths from './modules/paths/paths';
import emailTemplate from './modules/emailTemplate';
import studio from './modules/studio';
import address from './modules/address';
import cost from './modules/cost';
import event from './modules/event';
import performance from './modules/performance';

Vue.use(Vuex);

const store = new Vuex.Store({
  modules: {
    csrf,
    error,
    input,
    paths,
    algolia,
    student,
    user,
    address,
    emailTemplate,
    studio,
    cost,
    event,
    performance,
  }
});

export default store;