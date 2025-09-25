require('./bootstrap/bootstrap');

import config from './config/config';

import Vue from 'vue';

import 'vue-tel-input/dist/vue-tel-input.css';
import VueTelInput from 'vue-tel-input';

import BootstrapVue from 'bootstrap-vue';
import Notifications from 'vue-notification'

import store from './store/index';

import components from './bootstrap/components';

Vue.prototype.$config = config;
Vue.use(VueTelInput);
Vue.use(BootstrapVue);
Vue.use(Notifications);


const app = new Vue({
  el: '#app',
  components: components,
  store,
});
