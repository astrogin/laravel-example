<template>
  <div>
    <table class="table">
      <thead>
      <tr>
        <th scope="col">Position</th>
        <th scope="col">Phone type</th>
        <th scope="col">Phone</th>
        <th scope="col">Notes</th>
        <th scope="col" />
      </tr>
      </thead>
      <tbody>
      <tr v-for="(input, index) in inputs">
        <td>
          <div class="form-group">
            <select class="form-control" :name="'contacts[' + index + '][position]'" v-model="inputs[index].position">
              <option v-for="position in positions" :value="position.value">
                {{ position.label }}
              </option>
            </select>
          </div>
        </td>
        <td>
          <div class="form-group">
            <select class="form-control" :name="'contacts[' + index + '][type]'"
                    v-model="inputs[index].type" :disabled="index <= 1">
              <option v-for="phone in phoneTypes" :value="phone.value">
                {{ phone.label }}
              </option>
            </select>
            <input v-if="index <= 1" type="hidden" :name="'contacts[' + index + '][type]'" v-model="inputs[index].type">
          </div>
        </td>
        <td>
          <vue-tel-input v-model="inputs[index].phone"
                         :class="{'border-danger': errors['contacts.' + index + '.phone']}" />
          <small v-if="errors['contacts.' + index + '.phone']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['contacts.' + index + '.phone']">
              {{ error }}
            </p>
          </small>
          <input type="hidden" :name="'contacts[' + index + '][phone]'" v-model="inputs[index].phone">
        </td>
        <td>
          <textarea class="form-control" :name="'contacts[' + index + '][note]'"
                    :class="{'border-danger': errors['contacts.' + index + '.note']}"
                    v-model="inputs[index].note" rows="3" />
          <small v-if="errors['contacts.' + index + '.note']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['contacts.' + index + '.note']">
              {{ error }}
            </p>
          </small>
        </td>
        <td>
          <a class="btn btn-outline-danger" v-if="index > 1" @click="deleteOneContactRow(index)">Delete contact</a>
        </td>
      </tr>
      </tbody>
    </table>
    <a class="btn btn-outline-success" @click="addNewContactRow">Add Contact +</a>
  </div>
</template>
<script>
  import {mapGetters} from 'vuex';

  export default {
    props: ['phones'],
    data() {
      return {
        checked: true,
        inputs: [],
        inputPhone: '',
        phoneTypes: [
          {value: 'studio_phone', label: 'Studio phone'},
          {value: 'cell_phone', label: 'Cell phone'},
          {value: 'home_phone', label: 'Home phone'},
          {value: 'other_phone', label: 'Other phone'},
          {value: 'fax', label: 'Fax'},
        ],
        positions: [
          {value: 'owner', label: 'Owner'},
          {value: 'director', label: 'Director'},
          {value: 'co-owner', label: 'Co-owner'},
          {value: 'competition director', label: 'Competition director'},
          {value: 'teacher', label: 'Teacher'},
          {value: 'office stuff', label: 'Office stuff'},
        ],
      };
    },
    mounted() {
      let self = this;
      if (self.phones && self.phones.length) {
        self.phones.forEach(function (phone) {
          self.inputs.push({
            position: phone.position,
            type: phone.type,
            phone: phone.phone,
            note: phone.note
          });
        })
      } else {
        self.inputs.push({
            position: 'owner',
            type: 'studio_phone',
            phone: '',
            note: ''
          },
          {
            position: 'owner',
            type: 'cell_phone',
            phone: '',
            note: ''
          })
      }
    },
    methods: {
      addNewContactRow() {
        this.inputs.push({
          position: 'owner',
          type: 'studio_phone',
          phone: '',
          note: ''
        });
      },
      deleteOneContactRow(index) {
        this.inputs.splice(index, 1)
      },
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>