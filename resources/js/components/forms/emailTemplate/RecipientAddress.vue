<template>
  <div class="text-left">
    <table class="table text-center">
      <thead>
      <tr>
        <th scope="col">Recipient Address</th>
        <th scope="col" />
      </tr>
      </thead>
      <tbody>
      <tr v-for="(input, index) in inputs">
        <td>
          <div class="form-group">
            <input type="text" class="form-control"
                   :class="{'border-danger': errors['recipient_addresses.' + index + '.name']}"
                   :name="'recipient_addresses[' + index + '][name]'" v-model="inputs[index].name"
                   placeholder="Recipient Address" maxlength="65535">
            <small v-if="errors['recipient_addresses.' + index + '.name']" class="form-text text-danger">
              <p class="mb-0 float-left" v-for="error in errors['recipient_addresses.' + index + '.name']">
                {{ error }}
              </p>
            </small>
          </div>
        </td>
        <td>
          <a class="btn btn-outline-danger" @click="deleteAddressRow(index)">Delete Recipient Address</a>
        </td>
      </tr>
      </tbody>
    </table>
    <a class="btn btn-outline-success" @click="addAddressRow">Add Recipient Address +</a>
  </div>
</template>
<script>
  import {mapGetters} from 'vuex';

  export default {
    props: {
      addresses: {
        type: Array,
        required: false
      }
    },
    data() {
      return {
        inputs: [],
      };
    },
    mounted() {
      let self = this;

      setTimeout(function () {
        if (self.addresses) {
          self.addresses.forEach(function (address) {
            self.inputs.push(address)
          })
        }
      }, 0);

    },
    methods: {
      addAddressRow() {
        this.inputs.push({
          name: '',
        });
      },
      deleteAddressRow(index) {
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