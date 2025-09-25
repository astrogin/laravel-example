<template>
  <div class="text-center">
    <div>
      <div class="col-md-5 d-inline-block align-top">
        <h4>Event</h4>
        <p>Event: {{ event.location_name }}</p>
        <p>Location: {{ event.event_address.full_address }}</p>
        <p>Starts: {{ event.start_date }}</p>
        <p>Ends: {{ event.end_date }}</p>
      </div>
    </div>
    <form :action="getReservePerformancesPath(event.id)" method="post">
      <csrf />
      <div class="col-md-6 d-inline-block">
        <div class="form-group">
          <label for="performance_count"><h4># of Anticipated Entries</h4></label>
          <p>Total remaining performance openings for this event are: {{ freePerformances }}</p>
          <p>You may reserve a maximum of {{ freePerformances }} performances.</p>
          <input type="number" class="form-control" name="payment[performance_count]" step="1"
                 :class="{'border-danger': errors['payment.performance_count']}"
                 id="performance_count" placeholder="# of Anticipated Entries" v-model="data.performance_count">
          <small v-if="errors['payment.performance_count']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.performance_count']">{{ error }}</p>
          </small>
        </div>
        <h4>Payment Data</h4>
        <div class="form-group">
          <label for="first_name"><strong>First name</strong></label>
          <input type="text" class="form-control" name="payment[first_name]" id="first_name" placeholder="First name"
                 :class="{'border-danger': errors['payment.first_name']}" v-model="data.first_name">
          <small v-if="errors['payment.first_name']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.first_name']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label for="last_name"><strong>Last name</strong></label>
          <input type="text" class="form-control" name="payment[last_name]" id="last_name" placeholder="Last name"
                 :class="{'border-danger': errors['payment.last_name']}" v-model="data.last_name">
          <small v-if="errors['payment.last_name']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.last_name']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label><strong>Address</strong></label>
          <address-auto-complete
            input-name="payment[address]"
            err-name="payment.address"
            :default-address="data.address" />
        </div>
        <div class="form-group">
          <label for="card_number"><strong>Card Number</strong></label>
          <input type="number" class="form-control" name="payment[card_number]" id="card_number"
                 placeholder="Card Number"
                 :class="{'border-danger': errors['payment.card_number']}" v-model="data.card_number">
          <small v-if="errors['payment.card_number']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.card_number']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label for="card_name"><strong>Name on Card</strong></label>
          <input type="text" class="form-control" name="payment[card_name]" id="card_name" placeholder="Name on Card"
                 :class="{'border-danger': errors['payment.card_name']}" v-model="data.card_name">
          <small v-if="errors['payment.card_name']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.card_name']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label><strong>Exp. Date</strong></label>
          <date-picker :bootstrap-styling="true" name="payment[exp_date]" id="exp_date"
                       :class="{'border-danger': errors['payment.exp_date']}" format="MM-yyyy"
                       placeholder="Expire date" minimum-view="month" v-model="data.exp_date" />
          <small v-if="errors['payment.exp_date']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.exp_date']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label for="cvv_code"><strong>CVV Code</strong></label>
          <input type="text" class="form-control" name="payment[cvv_code]" id="cvv_code" placeholder="CVV Code"
                 :class="{'border-danger': errors['payment.cvv_code']}" v-model="data.cvv_code">
          <small v-if="errors['payment.cvv_code']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.cvv_code']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label for="email_receipt"><strong>Email Receipt to</strong></label>
          <input type="email" class="form-control" name="payment[email_receipt]" id="email_receipt"
                 placeholder="Email Receipt to" :class="{'border-danger': errors['payment.email_receipt']}"
                 v-model="data.email_receipt">
          <small v-if="errors['payment.email_receipt']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['payment.email_receipt']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label>Phone (Optional)</label>
          <vue-tel-input />
        </div>
        <div class="form-group">
          <label for="total">Total</label>
          <small><p>The cost to reserve a slot is $500. This will be applied to your balance due.</p></small>
          <div class="input-group flex-nowrap">
            <div class="input-group-prepend">
              <span class="input-group-text">$</span>
            </div>
            <input type="number" class="form-control" placeholder="Total" id="total" disabled value="500">
          </div>
        </div>
        <div class="form-group col-md-10 d-inline-block">
          <input type="checkbox" class="form-check-input" id="terms" @click="terms = !terms">
          <label class="form-check-label red-color" for="terms">I acknowledge my deposit and reservation space will be lost if my entries are not received
            and paid in full at least 28 days (for regionals) and/or 35 days (for finals) before the event. </label>
        </div>
        <div class="form-group">
          <button class="btn btn-outline-info mb-3" type="button" data-toggle="collapse" data-target="#terms_content"
                  aria-expanded="false" aria-controls="collapseExample">
            Terms
          </button>
          <div class="collapse" id="terms_content">
            <div class="card card-body">
              <p>Terms and Conditions:</p>
              <p>To keep your Guaranteed Reservation</p>
              <p>Full payment must be made by the registration deadline no later than 28 days prior to the event.</p>
              <p>If an event becomes full, you may be required to add performances before the 28 day deadline.</p>
              <p>Call the office to speak to a studio concierge or event manager, 919-363-2900.</p>
            </div>
          </div>
        </div>
        <input type="hidden" name="payment[system_type]" value="credit_card">
        <button type="submit" class="btn btn-primary col-md-12" :disabled="!terms">Submit</button>
      </div>
    </form>
  </div>
</template>
<script>
  import AddressAutoComplete from '../AddressAutoComplete.vue';
  import DatePicker from 'vuejs-datepicker';
  import csrf from '../../Csrf.vue';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      event: {
        type: Object,
        required: true,
      }
    },
    components: {
      AddressAutoComplete,
      DatePicker,
      csrf,
    },
    data() {
      return {
        terms: false,
        data: {},
        test: ''
      }
    },
    created() {
      console.log(this.event);
      this.data = this.$store.getters['input/old']('payment', {});

      if (this.data.exp_date) {
        let date = this.data.exp_date.split('-');
        this.data.exp_date = new Date(date[1], (date[0] - 1));
      }
    },
    methods: {
      ...mapActions({
        setEvent: 'event/setEvent',
      }),
      getReservePerformancesPath(id) {
        return this.$store.getters['paths/event/reservePerformances'](id);
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
      freePerformances() {
        return parseInt(this.event.max_performances_count) - parseInt(this.event.reserved_performances_count);
      },
    }
  }
</script>