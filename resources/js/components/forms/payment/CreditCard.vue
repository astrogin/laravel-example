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
        <label for="card_number"><strong>Card Number</strong></label>
        <input type="number" class="form-control" :name="inputName + '[card_number]'" id="card_number"
               placeholder="Card Number"
               :class="{'border-danger': errors[errorName + '.card_number']}" v-model="data.card_number">
        <small v-if="errors[errorName + '.card_number']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.card_number']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="card_name"><strong>Name on Card</strong></label>
        <input type="text" class="form-control" :name="inputName + '[card_name]'" id="card_name"
               placeholder="Name on Card" :class="{'border-danger': errors[errorName + '.card_name']}"
               v-model="data.card_name">
        <small v-if="errors[errorName + '.card_name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.card_name']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label><strong>Exp. Date</strong></label>
        <date-picker :bootstrap-styling="true" :name="inputName + '[exp_date]'" id="exp_date"
                     :class="{'border-danger': errors[errorName + '.exp_date']}" format="MM-yyyy"
                     placeholder="Expire date" minimum-view="month" v-model="data.exp_date" />
        <small v-if="errors[errorName + '.exp_date']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.exp_date']">{{ error }}</p>
        </small>
      </div>
      <div class="form-group">
        <label for="cvv_code"><strong>CVV Code</strong></label>
        <input type="text" class="form-control" :name="inputName + '[cvv_code]'" id="cvv_code"
               placeholder="CVV Code" :class="{'border-danger': errors[errorName + '.cvv_code']}"
               v-model="data.cvv_code">
        <small v-if="errors[errorName + '.cvv_code']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.cvv_code']">{{ error }}</p>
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
      <input type="hidden" :name="inputName + '[system_type]'" value="credit_card">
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

      console.log(this.errorName);
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    }
  }
</script>