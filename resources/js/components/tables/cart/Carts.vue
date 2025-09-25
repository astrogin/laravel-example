<template>
  <div class="text-center">
    <h2>Studio Cart</h2>
    <div class="d-inline-block text-center mb-5 mt-4">
      <div class="d-inline-block">
        <h5>Total Amount $ {{ cart.total }}</h5>
      </div>
      <div class="d-inline-block mr-1">
        <button class="btn btn-primary" v-b-modal.payment_type>Pay</button>
      </div>
      <b-modal id="payment_type" hide-footer title="Chose Payment Type">
        <a class="btn btn-primary d-inline-block text-white" v-b-modal.credit_card>By credit card</a>
        <a class="btn btn-primary d-inline-block text-white" v-b-modal.e_check>By e-check</a>
      </b-modal>
      <b-modal id="credit_card" hide-footer :visible="showCreditCardModal()" title="Credit Card Payment Type">
        <form :action="getPayPath()" method="post">
          <csrf />
          <credit-card-form
            input-name="cart[payment]"
          />
        </form>
      </b-modal>
      <b-modal id="e_check" hide-footer :visible="showECheckModal()" title="E-Check Payment Type">
        <form :action="getPayPath()" method="post">
          <csrf />
          <e-check-form
            input-name="cart[payment]"
          />
        </form>
      </b-modal>
    </div>
    <div class="table-responsive">
      <b-table hover :items="performances" :fields="fields">
        <template slot="total_amount" slot-scope="row">
          <p>$ {{ row.item.total_amount }}</p>
        </template>
        <template slot="show_details" slot-scope="row">
          <b-button size="sm" @click="row.toggleDetails" class="mr-2">
            {{ row.detailsShowing ? 'Hide' : 'Show'}} Details
          </b-button>
        </template>
        <template slot="row-details" slot-scope="row">
          <div>
            <b-card>
              <b-row class="mb-2">
                <b-col sm="3" class="text-sm-right"><b>Entry Amount:</b></b-col>
                <b-col>$ {{ row.item.entry_amount }}</b-col>
                <b-col sm="3" class="text-sm-right"><b>Media Opt Amount:</b></b-col>
                <b-col>$ {{ row.item.media_opt_amount }}</b-col>
              </b-row>
              <b-row class="mb-2">
                <b-col sm="3" class="text-sm-right"><b>Extra Time Amount:</b></b-col>
                <b-col>$ {{ row.item.extra_time_amount }}</b-col>
                <b-col sm="3" class="text-sm-right"><b>Title Amount:</b></b-col>
                <b-col>$ {{ row.item.title_amount }}</b-col>
              </b-row>
              <b-button size="sm" @click="row.toggleDetails">Hide Details</b-button>
            </b-card>
          </div>
        </template>
      </b-table>
    </div>
  </div>
</template>
<script>
  import CreditCardForm from '../../forms/payment/CreditCard.vue';
  import ECheckForm from '../../forms/payment/ECheck.vue';
  import csrf from '../../Csrf.vue';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      cart: {
        required: true,
      }
    },
    components: {
      CreditCardForm,
      ECheckForm,
      csrf,
    },
    data() {
      return {
        fields: ['id', 'name', 'level', 'division', 'class', 'average_age', 'category', 'total_amount', 'show_details'],
        performances: [],
      }
    },
    created() {
      console.log('cart', this.cart);
      this.performances = this.cart.performances;
    },
    methods: {
      getPayPath() {
        return this.$store.getters['paths/cart/pay'];
      },
      showECheckModal() {
        let cart = this.checkErrors();
        if (cart) {
          return cart.payment.system_type === 'e_check';
        }
        return false;
      },
      showCreditCardModal() {
        let cart = this.checkErrors();
        if (cart) {
          return cart.payment.system_type === 'credit_card';
        }
        return false;
      },
      checkErrors() {
        let matches = false;
        Object.keys(this.errors).forEach(function (key) {
          if (key.indexOf('cart.payment') !== -1) {
            matches = true;
          }
        });

        if (matches) {
          let cart = this.$store.getters['input/old']('cart', {});
          if (!$.isEmptyObject(cart) && cart.payment && cart.payment.system_type) {
            return cart
          }
        }
        return false;
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    }
  }
</script>