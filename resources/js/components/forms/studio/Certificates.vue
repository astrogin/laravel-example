<template>
  <div>
    <table class="table">
      <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Description</th>
        <th scope="col">Amount</th>
        <th scope="col">Expired date</th>
        <th scope="col" />
      </tr>
      </thead>
      <tbody>
      <tr v-for="(input, index) in inputs">
        <td>
          {{ input.certificate_id }}
          <input type="hidden" :name="'certificates[' + index + '][description][certificate_id]'"
                 v-model="input.certificate_id">
        </td>
        <td>
          <input type="text" class="form-control" :name="'certificates[' + index + '][description][description]'"
                 :class="{'border-danger': errors['certificates.' + index + '.description.description']}"
                 v-model="input.description">
          <small v-if="errors['certificates.' + index + '.description.description']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['certificates.' + index + '.description.description']">
              {{ error }}
            </p>
          </small>
        </td>
        <td>
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text">$</span>
            </div>
            <input type="number" class="form-control" :name="'certificates[' + index + '][amount]'"
                   :class="{'border-danger': errors['certificates.' + index + '.amount']}"
                   v-model="input.amount"
                   aria-label="Amount (to the nearest dollar)" min="0.00" max="999999.99" step="0.01">
            <div class="input-group-append">
              <span class="input-group-text">.00</span>
            </div>
          </div>
          <small v-if="errors['certificates.' + index + '.amount']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['certificates.' + index + '.amount']">
              {{ error }}
            </p>
          </small>
        </td>
        <td>
          <date-picker :bootstrap-styling="true" :name="'certificates[' + index + '][expired_date]'"
                       :class="{'border-danger': errors['certificates.' + index + '.expired_date']}"
                       v-model="input.expired_date" placeholder="Certificate expired date" />
          <small v-if="errors['certificates.' + index + '.expired_date']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['certificates.' + index + '.expired_date']">
              {{ error }}
            </p>
          </small>
        </td>
        <td>
          <a class="btn btn-outline-danger" @click="deleteOneCertificateRow(index)">Delete certificate</a>
        </td>
      </tr>
      </tbody>
    </table>
    <a class="btn btn-outline-success" @click="addNewCertificateRow">Add Certificate +</a>
  </div>
</template>
<script>
  import DatePicker from 'vuejs-datepicker';
  import {mapGetters} from 'vuex';

  export default {
    props: ['certificates'],
    components: {
      DatePicker
    },
    data() {
      return {
        inputs: [],
      };
    },
    mounted() {
      let self = this;
      if (self.certificates && self.certificates.length) {
        self.certificates.forEach(function (certificate) {
          self.inputs.push({
            certificate_id: certificate.description ? certificate.description.certificate_id : Date.now(),
            description: certificate.description && certificate.description.description ?
              certificate.description.description : '',
            amount: certificate.amount,
            expired_date: certificate.expired_date,
          })
        });
      }
    },
    methods: {
      addNewCertificateRow() {
        this.inputs.push({
          certificate_id: Date.now(),
          description: '',
          amount: '',
          expired_date: ''
        });
      },
      deleteOneCertificateRow(index) {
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