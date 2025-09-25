<template>
  <div>
    <form @submit.prevent="send" method="post">
      <input type="hidden" name="_token" :value="csrf">
      <input type="hidden" name="_method" :value="method">
      <button @click="deletePerformances" class="btn btn-outline-danger mr-5 mb-3" type="submit">Delete</button>
      <div class="table-responsive">
        <table class="table">
          <thead>
          <tr>
            <th scope="col">
              <div>
                <checkbox-select-all checkbox-class="performance_checkbox" />
              </div>
            </th>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Division</th>
            <th scope="col">Category</th>
            <th scope="col">Age</th>
            <th scope="col">Level</th>
            <th scope="col">Class</th>
            <th scope="col">Title</th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="(performance, index) in performances">
            <td>
              <div class="form-group form-check">
                <input class="form-check-input performance_checkbox" type="checkbox" name="students[]"
                       :value="performance.id">
              </div>
            </td>
            <th scope="row">{{ performance.id }}</th>
            <td>
              <a :href="getShowPerformancePath(performance.id)">{{ performance.name }}</a>
            </td>
            <td>{{ performance.division }}</td>
            <td>{{ performance.category }}</td>
            <td>{{ performance.average_age }}</td>
            <td>{{ performance.level }}</td>
            <td>{{ performance.class }}</td>
            <td>{{ performance.title }}</td>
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
      performances: {
        required: true
      },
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

    },
    methods: {
      send(e) {
        e.target.action = this.url;
        setTimeout(() => {
          e.target.submit();
        }, 0);
      },
      deletePerformances () {
        let path = this.$store.getters['paths/student/deleteStudents'];

        this.method = path.method;
        this.url = path.url;
      },
      getShowPerformancePath(id) {
        return this.$store.getters['paths/event/showPerformances'](id);
      },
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
