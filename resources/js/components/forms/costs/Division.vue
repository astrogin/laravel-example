<template>
  <div>
    <div class="form-group mb-5">
      <slot name="title"></slot>
      <div class="col-sm-3 d-inline-block">
        <label>
          <strong>Full Price Fees.</strong> <br>
          <small class="form-text text-muted">
            Credit Card or Cashiers Check On Site - 27-23 Days Prior To Event
          </small>
        </label>
        <input type="hidden" :name="inputName + '[full_price][id]'" v-model="division.full_price.id">
        <input type="number" class="form-control" :name="inputName + '[full_price][amount]'"
               placeholder="Enter price" v-model="division.full_price.amount" step="0.01">
        <small v-if="errors[errorName + '.full_price.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.full_price.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-3 d-inline-block">
        <label>
          <strong>Early Bird Fees.</strong> <br>
          <small class="form-text text-muted">
            Credit Card or Cashiers Check By 28 Day Deadline <br>
            *Postmark date
          </small>
        </label>
        <input type="hidden" :name="inputName + '[early_bird][id]'" v-model="division.early_bird.id">
        <input type="number" class="form-control" :name="inputName + '[early_bird][amount]'" placeholder="Enter price"
               v-model="division.early_bird.amount" step="0.01">
        <small v-if="errors[errorName + '.early_bird.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.early_bird.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-3 d-inline-block">
        <label>
          <strong>Early Bird Plus Fees.</strong> <br>
          <small class="form-text text-muted">
            Cashiers Check Only By 35 Day Deadline <br>
            *Postmark date
          </small>
        </label>
        <input type="hidden" :name="inputName + '[early_bird_plus][id]'" v-model="division.early_bird_plus.id">
        <input type="number" class="form-control" step="0.01" :name="inputName + '[early_bird_plus][amount]'"
               placeholder="Enter price" v-model="division.early_bird_plus.amount">
        <small v-if="errors[errorName + '.early_bird_plus.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.early_bird_plus.amount']">{{ error }}</p>
        </small>
      </div>
    </div>
  </div>
</template>
<script>
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      division: {
        required: true,
      },
      inputName: {
        required: true,
      },
      errorName: {
        required: true,
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>