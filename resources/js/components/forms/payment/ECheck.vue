<template>
  <div>
    <div class="col-md-12 d-inline-block">
      <h4>Payment Data</h4>
      <div class="form-group">
        <label for="first_name"><strong>First name</strong></label>
        <input type="text" class="form-control" :name="inputName + '[first_name]'" id="first_name"
               placeholder="First name" :class="{'border-danger': errors[errorName + '.first_name']}"
               v-model="data.first_name">
        <small v-if="errors[errorName + '.first_name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.first_name']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="last_name"><strong>Last name</strong></label>
        <input type="text" class="form-control" :name="inputName + '[last_name]'" id="last_name"
               placeholder="Last name"
               :class="{'border-danger': errors[errorName + '.last_name']}" v-model="data.last_name">
        <small v-if="errors[errorName + '.last_name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.last_name']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label><strong>Address</strong></label>
        <address-auto-complete
          :input-name="inputName + '[address]'"
          :err-name="errorName + '.address'"
          :default-address="data.address" />
      </div>
      <div class="form-group">
        <label for="bank_name"><strong>Bank Name</strong></label>
        <input type="text" class="form-control" :name="inputName + '[bank_name]'" id="bank_name"
               placeholder="Name on Card" :class="{'border-danger': errors[errorName + '.bank_name']}"
               v-model="data.bank_name">
        <small v-if="errors[errorName + '.bank_name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.bank_name']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="routing_number"><strong>Bank Routing Number</strong></label>
        <input type="number" class="form-control" :name="inputName + '[routing_number]'" id="routing_number"
               placeholder="Bank Routing Number" :class="{'border-danger': errors[errorName + '.routing_number']}"
               v-model="data.routing_number">
        <small v-if="errors[errorName + '.routing_number']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.routing_number']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="account_number"><strong>Bank Account Number</strong></label>
        <input type="number" class="form-control" :name="inputName + '[account_number]'" id="account_number"
               placeholder="Bank Account Number" :class="{'border-danger': errors[errorName + '.account_number']}"
               v-model="data.account_number">
        <small v-if="errors[errorName + '.account_number']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.account_number']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="account_name"><strong>Bank Account Name</strong></label>
        <input type="text" class="form-control" :name="inputName + '[account_name]'" id="account_name"
               placeholder="Bank Account Name" :class="{'border-danger': errors[errorName + '.account_name']}"
               v-model="data.account_name">
        <small v-if="errors[errorName + '.account_name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.account_name']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label><strong>Check Date</strong></label>
        <date-picker :bootstrap-styling="true" :name="inputName + '[check_date]'" id="exp_date"
                     :class="{'border-danger': errors[errorName + '.check_date']}" format="MM-dd-yyyy"
                     placeholder="Check date" v-model="data.check_date" />
        <small v-if="errors[errorName + '.check_date']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.check_date']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="check_number"><strong>Check Number</strong></label>
        <input type="number" class="form-control" :name="inputName + '[check_number]'" id="check_number"
               placeholder="Check Number"
               :class="{'border-danger': errors[errorName + '.check_number']}" v-model="data.check_number">
        <small v-if="errors[errorName + '.check_number']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.check_number']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="email_receipt"><strong>Email Receipt to</strong></label>
        <input type="email" class="form-control" :name="inputName + '[email_receipt]'" id="email_receipt"
               placeholder="Email Receipt to" :class="{'border-danger': errors[errorName + '.email_receipt']}"
               v-model="data.email_receipt">
        <small v-if="errors[errorName + '.email_receipt']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.email_receipt']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label>Phone (Optional)</label>
        <vue-tel-input />
      </div>
      <div class="form-group">
        <label for="total">Total</label>
        <div class="input-group flex-nowrap">
          <div class="input-group-prepend">
            <span class="input-group-text">$</span>
          </div>
          <input type="number" class="form-control" placeholder="Total" id="total" disabled value="500">
        </div>
      </div>
      <input type="hidden" :name="inputName + '[system_type]'" value="e_check">
      <button type="submit" class="btn btn-primary col-md-12">Submit</button>
    </div>
  </div>
</template>
<script>
  import AddressAutoComplete from '../AddressAutoComplete.vue';
  import DatePicker from 'vuejs-datepicker';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      inputName: {
        required: true,
      },
      errName: {
        required: false,
      }
    },
    components: {
      AddressAutoComplete,
      DatePicker,
    },
    data() {
      return {
        data: {},
        errorName: ''
      }
    },
    mounted() {
      this.errorName = this.errName ? this.errName :
        this.inputName.replace(/\[|\]/g, '.').substr(0, this.inputName.replace(/\[|\]/g, '.').length - 1);
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    }
  }
</script>