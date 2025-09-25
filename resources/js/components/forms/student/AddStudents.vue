<template>
  <div class="text-left">
    <div class="table-responsive">
      <table class="table">
        <thead>
        <tr>
          <th scope="col">First Name</th>
          <th scope="col">Last Name</th>
          <th scope="col">Birth Date</th>
          <th scope="col">Classification</th>
          <th scope="col">Gender</th>
          <th scope="col" />
        </tr>
        </thead>
        <tbody>
        <tr v-for="(input, index) in inputs">
          <td>
            <input type="text" class="form-control" :name="inputName + '[' + index + '][first_name]'"
                   :class="{'border-danger': errors[errorName + '.' + index + '.first_name']}"
                   v-model="inputs[index].first_name" placeholder="first name">
            <small v-if="errors[errorName + '.' + index + '.first_name']" class="form-text text-danger">
              <p class="mb-0 float-left" v-for="error in errors[errorName + '.' + index + '.first_name']">
                {{ error }}
              </p>
            </small>
          </td>
          <td>
            <input type="text" class="form-control" :name="inputName + '[' + index + '][last_name]'"
                   :class="{'border-danger': errors[errorName + '.' + index + '.last_name']}" v-model="input.last_name"
                   placeholder="last name">
            <small v-if="errors[errorName + '.' + index + '.last_name']" class="form-text text-danger">
              <p class="mb-0 float-left" v-for="error in errors[errorName + '.' + index + '.last_name']">
                {{ error }}
              </p>
            </small>
          </td>
          <td>
            <date-picker @selected="changeBirthDate" :bootstrap-styling="true"
                         :name="inputName + '[' + index + '][birth_date]'"
                         :class="{'border-danger': errors[errorName + '.' + index + '.birth_date']}"
                         placeholder="Birth Date" format="MM-dd-yyyy" v-model="inputs[index].birth_date" />
            <small v-if="errors[errorName + '.' + index + '.birth_date']" class="form-text text-danger">
              <p class="mb-0 float-left" v-for="error in errors[errorName + '.' + index + '.birth_date']">
                {{ error }}
              </p>
            </small>
          </td>
          <td>
            <div class="form-group">
              <select id="classification" :name="inputName + '[' + index + '][student_classification_id]'"
                      class="custom-select" v-model="input.student_classification_id">
                <option v-for="(classification, index) in classifications" :value="classification.id">
                  {{ classification.name }}
                </option>
              </select>
              <small v-if="errors[errorName + '.' + index + '.student_classification_id']"
                     class="form-text text-danger">
                <p class="mb-0 float-left"
                   v-for="error in errors[errorName + '.' + index + '.student_classification_id']">{{ error }}</p>
              </small>
            </div>
          </td>
          <td>
            <div class="form-group">
              <select id="gender" :name="inputName + '[' + index + '][gender]'"
                      class="form-control" v-model="input.gender">
                <option value="male">male</option>
                <option value="female">female</option>
                <option value="other">other</option>
                <option value="hide">hide</option>
              </select>
              <small v-if="errors[errorName + '.' + index + '.gender']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors[errorName + '.' + index + '.gender']">{{ error }}</p>
              </small>
            </div>
          </td>
          <td>
            <b-button @click="showModalStudents(index)">Add Existed Student</b-button>
            <a class="btn btn-outline-danger" v-if="index >= 1" @click="deleteOneStudentRow(index)">Delete Student</a>
          </td>
        </tr>
        </tbody>
      </table>
    </div>
    <a class="btn btn-outline-success" @click="addNewStudentRow">Create Students +</a>
    <b-modal ref="modalStudents" hide-footer title="Studio Students">
      <div class="d-block text-center">
        <select class="custom-select" v-model="chosenStudent">
          <option v-for="(student, index) in studioStudents" :value="index">
            {{ student.first_name }} {{ student.last_name }} ({{ student.birth_date }})
          </option>
        </select>
      </div>
      <b-button @click="addStudentFromModal" class="float-right mt-3">Add Student</b-button>
    </b-modal>
  </div>
</template>
<script>
  import DatePicker from 'vuejs-datepicker';
  import {mapGetters} from 'vuex';

  export default {
    props: {
      students: {
        required: false,
      },
      classifications: {
        required: true,
      },
      studioStudents: {
        required: false,
        default: () => []
      },
      inputName: {
        required: false,
        default: 'student'
      },
      errorName: {
        required: false,
        default: 'student'
      }
    },
    components: {
      DatePicker
    },
    data() {
      return {
        index: null,
        chosenStudent: 0,
        inputs: [],
      };
    },
    mounted() {
      let self = this;
      console.log(self.students);
      if (self.students && self.students.length) {
        self.students.forEach(function (student) {
          self.inputs.push({
            birth_date: student.birth_date,
            first_name: student.first_name,
            last_name: student.last_name,
            student_classification_id: student.student_classification_id,
            gender: student.gender,
          })
        })
      } else {
        this.addNewStudentRow()
      }
      this.$emit('toggleStudent', this.inputs);
    },
    methods: {
      addNewStudentRow() {
        this.inputs.push({
          birth_date: '',
          first_name: '',
          last_name: '',
          student_classification_id: 1,
          gender: 'male'
        });
        this.$emit('toggleStudent', this.inputs);
      },
      deleteOneStudentRow(index) {
        this.inputs.splice(index, 1);
        this.$emit('toggleStudent', this.inputs);
      },
      showModalStudents(index) {
        this.index = index;
        this.$refs.modalStudents.show();
      },
      addStudentFromModal() {
        this.$set(this.inputs, this.index, this.studioStudents[this.chosenStudent]);
        this.$refs.modalStudents.hide();
      },
      changeBirthDate() {
        this.$emit('toggleStudent', this.inputs);
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>
