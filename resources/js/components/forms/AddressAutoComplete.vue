<template>
  <div>
    <div v-if="same" class="form-group form-check text-center">
      <input @click="toggleAddress" type="checkbox" class="form-check-input" :name="sameName"
             id="the-same-address" :checked="sameValue">
      <label class="form-check-label" for="the-same-address">{{ sameLabel }}</label>
    </div>
    <div v-if="hide">
      <input type="search" ref="address" :placeholder="placeholder"
             class="form-control" :class="{'border-danger': errors[errorName + '.full_address']}"
             :name="inputName + '[full_address]'" v-model="fullAddress" />
      <small v-if="errors[errorName + '.full_address']" class="form-text text-danger">
        <p class="mb-0 float-left" v-for="error in errors[errorName + '.full_address']">
          {{ error }}
        </p>
      </small>
      <div v-if="showSuggestion" class="mt-5 text-center d-block">
        <div class="form-group col-md-5 d-inline-block">
          <label><strong>Address</strong></label>
          <input type="text" class="form-control" :name="inputName + '[address]'"
                 :class="{'border-danger': errors[errorName + '.address']}"
                 placeholder="Address" v-model="inputAddress">
          <small v-if="errors[errorName + '.address']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors[errorName + '.address']">
              {{ error }}
            </p>
          </small>
        </div>
        <div class="form-group col-md-5 d-inline-block">
          <label><strong>Country</strong></label>
          <input type="text" class="form-control" :name="inputName + '[country]'"
                 :class="{'border-danger': errors[errorName + '.country']}"
                 placeholder="Country" v-model="country">
          <small v-if="errors[errorName + '.country']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors[errorName + '.country']">
              {{ error }}
            </p>
          </small>
        </div>
        <div class="form-group col-md-5 d-inline-block">
          <label><strong>City</strong></label>
          <input type="text" class="form-control" :name="inputName + '[city]'"
                 :class="{'border-danger': errors[errorName + '.city']}"
                 placeholder="City" v-model="city">
          <small v-if="errors[errorName + '.city']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors[errorName + '.city']">
              {{ error }}
            </p>
          </small>
        </div>
        <div class="form-group col-md-5 d-inline-block">
          <label><strong>Zip</strong></label>
          <input type="text" class="form-control" :name="inputName + '[zip]'"
                 :class="{'border-danger': errors[errorName + '.zip']}"
                 placeholder="Zip" v-model="zip">
          <small v-if="errors[errorName + '.zip']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors[errorName + '.zip']">
              {{ error }}
            </p>
          </small>
        </div>
      </div>
      <input v-for="(value, index) in address" type="hidden" :name="inputName +'[' + index + ']'" :value="value">
      <input type="hidden" :name="inputName + '[id]'" v-model="id">
      <input type="hidden" :name="inputName + '[country_code]'" v-model="countryCode">
    </div>
  </div>
</template>
<script>
  import {mapGetters} from 'vuex';

  export default {
    props: {
      inputName: {
        type: String,
        default: 'address'
      },
      errName: {
        required: false,
      },
      placeholder: {
        type: String,
        default: 'Enter address'
      },
      same: {
        type: Boolean,
        default: false
      },
      sameActive: {
        type: Boolean,
        default: false
      },
      sameLabel: {
        type: String,
        default: 'Use the same address'
      },
      sameName: {
        type: String,
        default: 'same_address'
      },
      defaultAddress: {
        type: Object,
        required: false
      },
    },
    data() {
      return {
        address: [],
        hide: true,
        city: '',
        country: '',
        inputAddress: '',
        zip: '',
        showSuggestion: false,
        fullAddress: '',
        setSame: false,
        sameValue: false,
        id: '',
        errorName: 'address',
        countryCode: '',
      }
    },
    mounted() {
      this.reRender();
      if (this.sameActive && !this.defaultAddress) {
        this.hide = false;
        this.sameValue = true;
      }
      this.errorName = this.errName ? this.errName : this.inputName;
    },
    methods: {
      toggleAddress() {
        this.hide = !this.hide;

        if (this.hide === true) {

          let self = this;
          this.sameValue = false;
          setTimeout(function () {
            self.reRender();
          }, 0);

        } else {
          this.sameValue = true;
        }
      },
      reRender() {
        let self = this;

        let autoComplete = algoliaPlaces({
          appId: this.credentials.appId,
          apiKey: this.credentials.apiKey,
          container: this.$refs.address
        });

        autoComplete.on('change', function resultSelected(e) {
          self.address = {
            lat: e.suggestion.latlng.lat,
            lng: e.suggestion.latlng.lng,
          };
          self.city = e.suggestion.city;
          self.country = e.suggestion.country;
          self.inputAddress = e.suggestion.name;
          self.zip = e.suggestion.postcode;
          self.fullAddress = e.suggestion.value;
          self.countryCode = e.suggestion.countryCode;

          self.showSuggestion = true;
        });

        if (self.defaultAddress) {
          self.id = self.defaultAddress.id;
          self.city = self.defaultAddress.city;
          self.country = self.defaultAddress.country;
          self.inputAddress = self.defaultAddress.address;
          self.zip = self.defaultAddress.zip;
          self.fullAddress = self.defaultAddress.full_address;
          self.countryCode = self.defaultAddress.country_code;
          self.address = {
            lat: self.defaultAddress.lat,
            lng: self.defaultAddress.lng,
          };
          if (self.defaultAddress.country) {
            self.showSuggestion = true;
          }
        }
      },
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
        credentials: 'algolia/getCredentials',
      }),
    },
  };
</script>