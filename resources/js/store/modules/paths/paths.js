import studio from './studios';
import student from './students';
import template from './emailTemplate';
import costs from './costs';
import event from './event';
import cart from './cart';

const modules = {
  studio,
  student,
  template,
  costs,
  event,
  cart,
};

export default {
  namespaced: true,
  modules,
}