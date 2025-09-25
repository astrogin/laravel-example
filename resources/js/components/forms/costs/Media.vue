<template>
  <div>
    <div class="form-group mb-5">
      <h5 class="mb-5">Media Fee</h5>
      <div class="col-sm-3 d-inline-block">
        <label>
          Student
        </label>
        <input type="hidden" :name="inputName + '[media_fee_student][id]'" v-model="media.media_fee_student.id">
        <input type="number" class="form-control" :name="inputName + '[media_fee_student][amount]'"
               placeholder="Enter price" v-model="media.media_fee_student.amount" step="0.01">
        <small v-if="errors[errorName + '.media_fee_student.amount']" class="form-text text-danger">
          <p class="mb-0 float-left"
             v-for="error in errors[errorName + '.media_fee_student.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-3 d-inline-block">
        <label>
          2nd Sibling
        </label>
        <input type="hidden" :name="inputName + '[media_fee_2nd_sibling][id]'" v-model="media.media_fee_2nd_sibling.id">
        <input type="number" class="form-control" :name="inputName + '[media_fee_2nd_sibling][amount]'"
               placeholder="Enter price" v-model="media.media_fee_2nd_sibling.amount" step="0.01">
        <small v-if="errors[errorName + '.media_fee_2nd_sibling.amount']" class="form-text text-danger">
          <p class="mb-0 float-left"
             v-for="error in errors[errorName + '.media_fee_2nd_sibling.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-3 d-inline-block">
        <label>
          Add'l Siblings
        </label>
        <input type="hidden" :name="inputName + '[media_fee_add_sibling][id]'" v-model="media.media_fee_add_sibling.id">
        <input type="number" class="form-control" :name="inputName + '[media_fee_add_sibling][amount]'"
               placeholder="Enter price" v-model="media.media_fee_add_sibling.amount" step="0.01">
        <small v-if="errors[errorName + '.media_fee_add_sibling.amount']" class="form-text text-danger">
          <p class="mb-0 float-left"
             v-for="error in errors[errorName + '.media_fee_add_sibling.amount']">{{ error }}</p>
        </small>
      </div>
    </div>
  </div>
</template>
<script>
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      media: {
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