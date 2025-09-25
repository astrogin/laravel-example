const state = {
  baseAdmin: '/admin',
};

const getters = {
  addStudent: (state) => (studio) => {
    return `${state.baseAdmin}/studios/${studio}/students/create`
  },
  showStudents: () => (studio) => {
    return `${state.baseAdmin}/students/search?studio_id=${studio}`;
  },
  createUserForStudio: (state) => (studio) => {
    return `${state.baseAdmin}/studios/${studio}/user`;
  },
  deleteStudio: (state) => (studio) => {
    return `${state.baseAdmin}/studios/${studio}`
  },
  showEvents: (state) => (studio) => {
    return `${state.baseAdmin}/events/search?studio_id=${studio}`;
  },
  showStudio: (state) => (studio) => {
    return `${state.baseAdmin}/studios/${studio}`;
  },
};

export default {
  namespaced: true,
  state,
  getters,
};
