<template>
  <div>
    <form @submit.prevent="submit" :action="route" method="post">
      <csrf />
      <div v-if="isAdmin" class="mb-5 mt-5">
        <div class="custom-control custom-switch d-inline-block">
          <b-form-checkbox v-model="+data.studio_locked" name="studio_locked" switch>
            Studio Lock
          </b-form-checkbox>
        </div>
        <div class="custom-control custom-switch d-inline-block">
          <b-form-checkbox v-model="+data.payment_locked" name="payment_locked" switch>
            Payment Lock
          </b-form-checkbox>
        </div>
        <div class="custom-control custom-switch d-inline-block">
          <b-form-checkbox v-model="+data.music_locked" name="music_locked" switch>
            Music Lock
          </b-form-checkbox>
        </div>
      </div>
      <div class="form-group col-md-4 d-inline-block">
        <label for="studio_name"><strong>Studio name</strong></label>
        <input type="text" class="form-control" id="studio_name" v-model="data.name"
               :class="{'border-danger': errors.studio_name}" name="studio_name" placeholder="Enter studio name">
        <small v-if="errors.studio_name" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.studio_name">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-3 d-inline-block">
        <label for="studio_email"><strong>Studio email</strong></label>
        <input type="email" class="form-control" id="studio_email" :class="{'border-danger': errors.studio_email}"
               name="studio_email" placeholder="Enter studio email" v-model="data.email">
        <small v-if="errors.studio_email" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.studio_email">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-2 d-inline-block">
        <label for="letter_code">Letter code</label>
        <input type="text" class="form-control" id="letter_code" name="studio_letter_code" v-model="data.letter_code"
               placeholder="Enter letter code" :class="{'border-danger': errors.studio_letter_code}">
        <small v-if="errors.studio_letter_code" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.studio_letter_code">{{ error }}</p>
        </small>
      </div>
      <div v-if="isAdmin" class="form-group col-md-2 d-inline-block">
        <label for="critiques_link">Critiques File Link</label>
        <input type="text" class="form-control" id="critiques_link" :class="{'border-danger': errors.critiques_link}"
               name="critiques_link" v-model="data.critiques_file_link">
        <small v-if="errors.critiques_link" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.critiques_link">{{ error }}</p>
        </small>
      </div>
      <div class="mt-5 mb-5">
        <div class="text-center mb-4">
          <h4>Studio Staff</h4>
        </div>
        <staff-form :staff="data.staff" />
      </div>
      <div class="mt-5 mb-5">
        <div class="text-center mb-4">
          <h4>Main Studio Address</h4>
        </div>
        <address-auto-complete input-name="main_studio_address" :default-address="data.local_address" />
      </div>
      <div class="mt-5 mb-5">
        <div class="text-center mb-4">
          <h4>Teacher Packet Address
            <popover info="Enter the mailing address where you wish to receive your teacher packets"
                     name="more info" />
          </h4>
        </div>
        <address-auto-complete
          input-name="teacher_packet_address"
          :same="true"
          same-label="Use studio address"
          :default-address="data.delivery_address"
          same-name="teacher-same-address"
        />
      </div>
      <div class="mt-5 mb-5">
        <div class="text-center mb-4">
          <h4>Phone Information</h4>
        </div>
        <phone-form :phones="data.contacts" />
      </div>
      <div v-if="isAdmin" class="mt-5 mb-5">
        <div class="text-center mb-4">
          <h4>Incentives</h4>
        </div>
        <div class="mt-5 mb-5">
          <div class="text-center mb-4">
            <h5>Gift Certificate</h5>
          </div>
          <certificate-form :certificates="data.certificates" />
        </div>
        <div class="mt-5 mb-5">
          <div class="text-center mb-4">
            <h5>Voucher</h5>
          </div>
          <div>
            <div class="form-group col-md-3 d-inline-block">
              <label for="voucher_id">ID</label>
              <input class="form-control" type="text" name="voucher[description][id]" id="voucher_id"
                     :class="{'border-danger': errors[`voucher.description.id`]}"
                     placeholder="Voucher ID" v-model="data.voucher_id">
              <small v-if="errors['voucher.description.id']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['voucher.description.id']">{{ error }}</p>
              </small>
            </div>
            <div class="col-md-4 d-inline-block">
              <label for="voucher_amount">Amount</label>
              <input type="number" class="form-control" name="voucher[amount]" id="voucher_amount"
                     :class="{'border-danger': errors['voucher.amount']}" v-model="data.voucher_amount"
                     placeholder="Amount" min="0.00" max="999999.99" step="0.01">
              <small v-if="errors['voucher.amount']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['voucher.amount']">{{ error }}</p>
              </small>
            </div>
            <div class="col-md-4 d-inline-block">
              <label for="voucher_expired_date">Expired Date</label>
              <date-picker :bootstrap-styling="true" name="voucher[expired_date]" id="voucher_expired_date"
                           placeholder="Voucher expired date" :class="{'border-danger': errors['voucher.expired_date']}"
                           v-model="data.voucher_expired_date" />
              <small v-if="errors['voucher.expired_date']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['voucher.expired_date']">{{ error }}</p>
              </small>
            </div>
          </div>
          <div class="text-center mb-4 mt-4">
            <h5>Rebate</h5>
          </div>
          <div>
            <div class="col-md-3 d-inline-block">
              <label for="rebate_minimum_to_apply">Minimum to apply:</label>
              <input type="number" class="form-control" name="rebate[description][minimum_to_apply]"
                     id="rebate_minimum_to_apply"
                     :class="{'border-danger': errors['rebate.description.minimum_to_apply']}"
                     v-model="data.rebate_minimum_to_apply"
                     placeholder="Amount minimum to apply" min="0.00" max="999999.99" step="0.01">
              <small v-if="errors['rebate.description.minimum_to_apply']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['rebate.description.minimum_to_apply']">{{ error
                  }}</p>
              </small>
            </div>
            <div class="form-group col-md-4 d-inline-block">
              <label for="rebate_amount">Amount</label>
              <input type="number" class="form-control" name="rebate[amount]" id="rebate_amount"
                     v-model="data.rebate_amount"
                     placeholder="Amount" min="0.00" max="999999.99" step="0.01">
              <small v-if="errors['rebate.amount']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['rebate.amount']">{{ error }}</p>
              </small>
            </div>
            <div class="col-md-4 d-inline-block">
              <label for="rebate_expired_date">Expired Date</label>
              <date-picker :bootstrap-styling="true" name="rebate[expired_date]" id="rebate_expired_date"
                           placeholder="Rebate expired date" :class="{'border-danger': errors['rebate.expired_date']}"
                           v-model="data.rebate_expired_date" />
              <small v-if="errors['rebate.expired_date']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['rebate.expired_date']">{{ error }}</p>
              </small>
            </div>
          </div>
          <div>
            <div class="col-md-5 d-inline-block">
              <div class="text-center mb-4 mt-4">
                <h5>Free Entry</h5>
              </div>
              <div>
                <ul class="list-group">
                  <li class="list-group-item">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="free_solo"
                             name="free_entry[description][free_solo]"
                             :checked="data.free_entry && data.free_entry.description ?
                             data.free_entry.description.free_solo : ''">
                      <label class="form-check-label w-100" for="free_solo">Free Solo</label>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="free_duet_trio"
                             name="free_entry[description][free_duet_trio]"
                             :checked="data.free_entry && data.free_entry.description ?
                             data.free_entry.description.free_duet_trio : ''">
                      <label class="form-check-label w-100" for="free_duet_trio">
                        Free Duet/Trio
                      </label>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="free_small_group"
                             name="free_entry[description][free_small_group]"
                             :checked="data.free_entry && data.free_entry.description ?
                             data.free_entry.description.free_small_group : ''">
                      <label class="form-check-label w-100" for="free_small_group">
                        Free Small Group
                      </label>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="free_large_group"
                             name="free_entry[description][free_large_group]"
                             :checked="data.free_entry && data.free_entry.description ?
                             data.free_entry.description.free_large_group : ''">
                      <label class="form-check-label w-100" for="free_large_group">
                        Free Large Group
                      </label>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="free_line"
                             name="free_entry[description][free_line]"
                             :checked="data.free_entry && data.free_entry.description ?
                             data.free_entry.description.free_line : ''">
                      <label class="form-check-label w-100" for="free_line">Free Line</label>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="free_mega_line"
                             name="free_entry[description][free_mega_line]"
                             :checked="data.free_entry && data.free_entry.description ?
                             data.free_entry.description.free_mega_line : ''">
                      <label class="form-check-label w-100" for="free_mega_line">
                        Free Mega Line
                      </label>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="form-check">
                      <date-picker :bootstrap-styling="true" name="free_entry[expired_date]"
                                   id="free_entry_expired_date" placeholder="Free entry expired date"
                                   v-model="data.free_entry.expired_date" />
                      <small v-if="errors['free_entry.expired_date']" class="form-text text-danger">
                        <p class="mb-0 float-left" v-for="error in errors['free_entry.expired_date']">{{ error }}</p>
                      </small>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-md-5 d-inline-block">
              <div class="text-center mb-4">
                <h5><label for="media_fee">Media Fee Opt In</label></h5>
                <input type="checkbox" class="form-check-input" id="media_fee"
                       name="media_fee_opt_in">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center">
        <button class="btn btn-lg btn-success">Send</button>
      </div>
    </form>
  </div>
</template>
<script>
  import csrf from '../../Csrf.vue';
  import DatePicker from 'vuejs-datepicker';
  import CertificateForm from './Certificates.vue';
  import PhoneForm from './Phone.vue';
  import AddressAutoComplete from '../AddressAutoComplete.vue';
  import Popover from '../../Popover.vue';
  import StaffForm from './Staff.vue';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      studio: {
        type: Object,
        required: false,
      },
      route: {
        type: String,
        required: true,
      },
    },
    components: {
      csrf,
      DatePicker,
      CertificateForm,
      PhoneForm,
      AddressAutoComplete,
      Popover,
      StaffForm,
    },
    created() {
      this.setStudio();
      console.log('create')
    },
    methods: {
      ...mapActions({
        setStudio: 'studio/setStudio',
      }),
      submit(e) {
        $(e.target).find(":input").filter(function () {
          return !this.value;
        }).attr("disabled", "disabled");
        e.target.submit();
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
        data: 'studio/getStudio',
        isAdmin: 'user/isAdmin',
      }),
    },
  }
</script>