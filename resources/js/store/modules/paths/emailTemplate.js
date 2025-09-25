const state = {
  baseAdmin: '/admin',
};

const getters = {
  deleteTemplate: (state) => (template) => {
    return `${state.baseAdmin}/email-templates/${template}`;
  },
  editTemplate: (state) => (template) => {
    return `${state.baseAdmin}/email-templates/${template}/edit`;
  },
  storeTemplate: (state) => {
    return `${state.baseAdmin}/email-templates`;
  },
  updateTemplate: (state) => (template) => {
    return `${state.baseAdmin}/email-templates/${template}`;
  },
};

export default {
  namespaced: true,
  state,
  getters,
};
