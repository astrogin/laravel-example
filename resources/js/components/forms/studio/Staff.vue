<template>
  <div>
    <table class="table">
      <thead>
      <tr>
        <th scope="col">Position</th>
        <th scope="col">First Name</th>
        <th scope="col">Last Name</th>
        <th scope="col">Email</th>
        <th scope="col">Announce for Choreography</th>
        <th scope="col" />
      </tr>
      </thead>
      <tbody>
      <tr v-for="(input, index) in inputs">
        <td>
          <div class="form-group">
            <select class="form-control" :name="'staff[' + index + '][position]'" v-model="input.position">
              <option v-for="position in positions" :value="position.value">
                {{ position.label }}
              </option>
            </select>
          </div>
        </td>
        <td>
          <input type="text" class="form-control" :name="'staff[' + index + '][first_name]'"
                 :class="{'border-danger': errors['staff.' + index + '.first_name']}" v-model="input.first_name">
          <small v-if="errors['staff.' + index + '.first_name']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['staff.' + index + '.first_name']">
              {{ error }}
            </p>
          </small>
        </td>
        <td>
          <input type="text" class="form-control" :name="'staff[' + index + '][last_name]'"
                 :class="{'border-danger': errors['staff.' + index + '.last_name']}" v-model="input.last_name">
          <small v-if="errors['staff.' + index + '.last_name']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['staff.' + index + '.last_name']">
              {{ error }}
            </p>
          </small>
        </td>
        <td>
          <input type="email" class="form-control" :name="'staff[' + index + '][email]'"
                 :class="{'border-danger': errors['staff.' + index + '.email']}" v-model="input.email">
          <small v-if="errors['staff.' + index + '.email']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['staff.' + index + '.email']">
              {{ error }}
            </p>
          </small>
        </td>
        <td>
          <div class="form-check d-inline-block">
            <input class="form-check-input" type="radio" :id="'announce_true' + index"
                   :name="'staff[' + index + '][announce]'" value="true"
                   :checked="true">
            <label class="form-check-label" :for="'announce_true' + index">
              Yes
            </label>
          </div>
          <div class="form-check d-inline-block">
            <input class="form-check-input" type="radio" :id="'announce_false' + index"
                   :name="'staff[' + index + '][announce]'" value="false">
            <label class="form-check-label" :for="'announce_false' + index">
              No
            </label>
          </div>
        </td>
        <td>
          <a class="btn btn-outline-danger" v-if="index >= 1" @click="deleteOnePersonRow(index)">Delete person</a>
        </td>
      </tr>
      </tbody>
    </table>
    <a class="btn btn-outline-success" @click="addNewPersonRow">Add Staff +</a>
  </div>
</template>
<script>
  import {mapGetters} from 'vuex';

  export default {
    props: ['staff'],
    data() {
      return {
        checked: true,
        inputs: [],
        positions: [
          {value: 'owner', label: 'Owner'},
          {value: 'director', label: 'Director'},
          {value: 'co-owner', label: 'Co-owner'},
          {value: 'competition director', label: 'Competition director'},
          {value: 'teacher', label: 'Teacher'},
          {value: 'office stuff', label: 'Office stuff'},
        ]
      };
    },
    mounted() {
      let self = this;
      if (self.staff && self.staff.length) {
        self.staff.forEach(function (person) {
          self.inputs.push({
            position: person.position,
            first_name: person.first_name,
            last_name: person.last_name,
            email: person.email,
          })
        })
      } else {
        self.inputs.push({
          position: 'owner',
          first_name: '',
          last_name: '',
          email: '',
        })
      }
    },
    methods: {
      addNewPersonRow() {
        this.inputs.push({
          position: 'owner',
          first_name: '',
          last_name: '',
          email: '',
        })
      },
      deleteOnePersonRow(index) {
        this.inputs.splice(index, 1)
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>