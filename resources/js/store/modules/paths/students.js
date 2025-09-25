const state = {
  baseAdmin: '/admin',
  baseUser: '/user',
  routes: {
    setClassification: {
      url: '/admin/students/classification',
      method: 'patch',
    },
    families: {
      list: '/user/students/families',
      create: '/user/students/families/create',
      store: '/user/students/families',
    },
  }
};

const getters = {
  getRoutes: state => {
    return state.routes
  },

  deleteStudents: (state, getters, rootState, rootGetters) => {
    if (rootGetters['user/isAdmin']) {
      return getters.adminDeleteStudents;
    }
    return getters.userDeleteStudents;
  },
  adminDeleteStudents: (state) => {
    return {
      url: `${state.baseAdmin}/students`,
      method: 'delete',
    };
  },
  userDeleteStudents: (state) => {
    return {
      url: `${state.baseUser}/students`,
      method: 'delete',
    };
  },

  showStudent: (state, getters, rootState, rootGetters) => (student) => {
    if (rootGetters['user/isAdmin']) {
      return getters.adminShowStudents(student);
    }
    return getters.userShowStudents(student);
  },
  adminShowStudents: (state) => (student) => {
    return `${state.baseAdmin}/students/${student}`;
  },
  userShowStudents: (state) => (student) => {
    return `${state.baseUser}/students/${student}`;
  },

  updateStudent: (state, getters, rootState, rootGetters) => (student) => {
    if (rootGetters['user/isAdmin']) {
      return getters.adminUpdateStudent(student);
    }
    return getters.userUpdateStudent(student);
  },
  adminUpdateStudent: (state) => (student) => {
    return `${state.baseAdmin}/students/${student}`;
  },
  userUpdateStudent: (state) => (student) => {
    return `${state.baseUser}/students/${student}`;
  },

  storeStudent: (state, getters, rootState, rootGetters) => (studio) => {
    if (rootGetters['user/isAdmin']) {
      return getters.adminStoreStudent(studio.id);
    }
    return getters.userStoreStudent;
  },
  adminStoreStudent: (state) => (id) => {
    return `${state.baseAdmin}/studios/${id}/students`;
  },
  userStoreStudent: (state) => {
    return `${state.baseUser}/students`;
  },

  createStudent: (state, getters, rootState, rootGetters) => {
    if (rootGetters['user/isAdmin']) {
      return getters.adminCreateStudent;
    }
    return getters.userCreateStudent;
  },
  adminCreateStudent: (state) => {
    return `${state.baseAdmin}/students/create`;
  },
  userCreateStudent: (state) => {
    return `${state.baseUser}/students/create`;
  },

  userEditStudentFamily: (state) => (id) => {
    return `${state.baseUser}/students/families/${id}/edit`;
  },
  userUpdateStudentFamily: (state) => (id) => {
    return `${state.baseUser}/students/families/${id}`;
  },
  userDeleteStudentFamily: (state) => (id) => {
    return `${state.baseUser}/students/families/${id}`;
  },
};

export default {
  namespaced: true,
  state,
  getters,
};
