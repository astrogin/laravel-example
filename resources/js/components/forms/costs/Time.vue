<template>
  <div>
    <div class="form-group mb-5">
      <h5 class="mb-5">Extended(EXT) · Expanded(EXP) Time</h5>
      <div class="col-sm-3 d-inline-block">
        <label>
          <strong>EXT Solo & Duet/Trio.</strong> <br>
          <small class="form-text text-muted">
            Up to 3:15 Minutes <br>
            * per dancer
          </small>
        </label>
        <input type="hidden" :name="inputName + '[eight_min_ext_time][id]'" v-model="cost.eight_min_ext_time.id">
        <input type="number" class="form-control" :name="inputName + '[eight_min_ext_time][amount]'"
               placeholder="Enter price" v-model="cost.eight_min_ext_time.amount" step="0.01">
        <small v-if="errors[errorName + '.eight_min_ext_time.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.eight_min_ext_time.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-3 d-inline-block">
        <label>
          <strong>EXT All Groups / Lines.</strong> <br>
          <small class="form-text text-muted">
            Up to 6:00 Minutes <br>
            * per dancer
          </small>
        </label>
        <input type="hidden" :name="inputName + '[six_min_ext_time][id]'" v-model="cost.six_min_ext_time.id">
        <input type="number" class="form-control" :name="inputName + '[six_min_ext_time][amount]'"
               placeholder="Enter price" v-model="cost.six_min_ext_time.amount" step="0.01">
        <small v-if="errors[errorName + '.six_min_ext_time.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.six_min_ext_time.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-3 d-inline-block">
        <label>
          <strong>EXP All Groups / Lines / Mega-Lines.</strong> <br>
          <small class="form-text text-muted">
            Up to 8:00 Minutes <br>
            * per dancer
          </small>
        </label>
        <input type="hidden" :name="inputName + '[three_min_ext_time][id]'" v-model="cost.three_min_ext_time.id">
        <input type="number" class="form-control" step="0.01" :name="inputName + '[three_min_ext_time][amount]'"
               placeholder="Enter price" v-model="cost.three_min_ext_time.amount">
        <small v-if="errors[errorName + '.three_min_ext_time.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.three_min_ext_time.amount']">{{ error }}</p>
        </small>
      </div>
    </div>
  </div>
</template>
<script>
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      cost: {
        required: true,
      },
      inputName: {
        required: true,
      },
      errorName: {
        required: true,
      }
    },
    mounted() {
      console.log(this.cost);
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>