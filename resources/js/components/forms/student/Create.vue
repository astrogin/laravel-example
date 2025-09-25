<template>
  <div class="col-md-6 d-inline-block">
    <h2 class="mb-4">Create student</h2>
    <form :action="getStoreStudentPath()" method="post">
      <csrf />
      <div class="form-group">
        <label for="first_name"><strong>First name</strong></label>
        <input type="text" name="student[first_name]" v-model="data.first_name"
               :class="{'border-danger': errors['student.first_name']}"
               class="form-control" id="first_name" placeholder="Enter first name">
        <small v-if="errors['student.first_name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['student.first_name']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="last_name"><strong>Last name</strong></label>
        <input type="text" name="student[last_name]" v-model="data.last_name"
               :class="{'border-danger': errors['student.last_name']}"
               class="form-control" id="last_name" placeholder="Enter last name">
        <small v-if="errors['student.last_name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['student.last_name']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label><strong>Birth Date</strong></label>
        <date-picker :bootstrap-styling="true" name="student[birth_date]" placeholder="Birth Date"
                     :class="{'border-danger': errors['student.birth_date']}"
                     format="MM-dd-yyyy" v-model="data.birth_date" />
        <small v-if="errors['student.birth_date']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['student.birth_date']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="classification"><strong>Classification</strong></label>
        <select id="classification" name="student[student_classification_id]" class="custom-select"
                :class="{'border-danger': errors['student.student_classification_id']}"
                v-model="data.student_classification_id">
          <option v-for="(classification, index) in classifications" :value="classification.id">
            {{ classification.name }}
          </option>
        </select>
        <small v-if="errors['student.student_classification_id']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['student.student_classification_id']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="gender"><strong>Gender</strong></label>
        <select id="gender" name="student[gender]" class="form-control"
                :class="{'border-danger': errors['student.gender']}" v-model="data.gender">
          <option value="male">male</option>
          <option value="female">female</option>
          <option value="other">other</option>
          <option value="hide">hide</option>
        </select>
        <small v-if="errors['student.gender']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['student.gender']">{{ error }}</p>
        </small>
      </div>
      <button type="submit" class="btn btn-success">Submit</button>
    </form>
  </div>
</template>
<script>
  import csrf from '../../Csrf.vue';
  import DatePicker from 'vuejs-datepicker';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      classifications: {
        type: Array,
        required: true,
      },
      studio: {
        required: false,
      },
    },
    components: {
      csrf,
      DatePicker,
    },
    created() {
      this.setStudent();
    },
    methods: {
      ...mapActions({
        setStudent: 'student/setStudent',
      }),
      getStoreStudentPath() {
        return this.$store.getters['paths/student/storeStudent'](this.studio);
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
        data: 'student/getStudent'
      }),
    },
  }
</script>