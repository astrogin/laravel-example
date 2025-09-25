<template>
  <div>
    <form @submit.prevent="send" method="post">
      <input type="hidden" name="_token" :value="csrf">
      <input type="hidden" name="_method" :value="method">
      <button @click="deleteStudents" class="btn btn-outline-danger mr-5" type="submit">Delete</button>
      <a v-if="isUser" :href="getCreateStudentPath()" class="btn btn-primary">Create Student</a>
      <a class="btn btn-info text-white d-inline-block"
         :href="$store.state.paths.student.routes.families.list">Families</a>
      <div v-if="isAdmin" class="d-inline-block ml-5">
        <div class="input-group">
          <select id="classification" name="classification" class="custom-select">
            <option v-for="(classification, index) in parsedClassifications" :value="classification.id">
              {{ classification.name }}
            </option>
          </select>
          <div class="input-group-append">
            <button @click="setClassification" class="btn btn-outline-secondary" type="submit">
              Set classification
            </button>
          </div>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table">
          <thead>
          <tr>
            <th scope="col">
              <div>
                <checkbox-select-all checkbox-class="student_checkbox" />
              </div>
            </th>
            <th scope="col">#</th>
            <th scope="col">First Name</th>
            <th scope="col">Last Name</th>
            <th scope="col">Level</th>
            <th scope="col">Birth Date</th>
            <th scope="col">Gender</th>
            <th scope="col"># of Performances</th>
            <th scope="col">Competing Level</th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="(student, index) in parsedStudents">
            <td>
              <div class="form-group form-check">
                <input class="form-check-input student_checkbox" type="checkbox" name="students[]"
                       :value="student.id">
              </div>
            </td>
            <th scope="row">{{ student.id }}</th>
            <td>
              <a :href="getShowStudentPath(student.id)">{{ student.first_name }}</a>
            </td>
            <td>{{ student.last_name }}</td>
            <td>{{ student.classification.name }}</td>
            <td>{{ student.birth_date }}</td>
            <td>{{ student.gender }}</td>
            <td></td>
            <td>{{ student.classification.name }}</td>
          </tr>
          </tbody>
        </table>
      </div>
    </form>
  </div>
</template>
<script>
  import CheckboxSelectAll from '../../forms/CheckboxSelectAll.vue'
  import {mapGetters} from 'vuex';

  export default {
    props: {
      students: {
        type: String,
        required: true
      },
      classifications: {
        type: String,
        required: false,
      },
      role: {
        type: String,
        default: 'user'
      }
    },
    components: {
      CheckboxSelectAll
    },
    data() {
      return {
        method: 'post',
        url: '',
        parsedStudents: [],
        parsedClassifications: [],
      }
    },
    mounted() {

      this.parsedStudents = JSON.parse(this.students);

      if (this.classifications) {

        this.parsedClassifications = JSON.parse(this.classifications);
      }
    },
    methods: {
      send(e) {
        e.target.action = this.url;
        setTimeout(() => {
          e.target.submit();
        }, 0);
      },
      setClassification () {
        this.method = this.routes.setClassification.method;
        this.url = this.routes.setClassification.url;
      },
      deleteStudents () {
        let path = this.$store.getters['paths/student/deleteStudents'];

        this.method = path.method;
        this.url = path.url;
      },
      getShowStudentPath(id) {
        return this.$store.getters['paths/student/showStudent'](id);
      },
      getCreateStudentPath() {
        return this.$store.getters['paths/student/createStudent'];
      }
    },
    computed: {
      ...mapGetters({
        isAdmin: 'user/isAdmin',
        isUser: 'user/isUser',
        csrf: 'csrf/getCSRF',
        routes: 'paths/student/showStudent',
      }),
    },
  };
</script>
