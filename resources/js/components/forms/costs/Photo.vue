<template>
  <div>
    <div class="form-group mb-5">
      <h5 class="mb-5">* Photogenic (On Site Only)</h5>
      <div class="col-sm-5 d-inline-block">
        <label>
          First Photo
        </label>
        <input type="hidden" :name="inputName + '[first_photo][id]'" v-model="photo.first_photo.id">
        <input type="number" class="form-control" :name="inputName + '[first_photo][amount]'"
               placeholder="Enter price" v-model="photo.first_photo.amount" step="0.01">
        <small v-if="errors[errorName + '.first_photo.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.first_photo.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-5 d-inline-block">
        <label>
          Each Add'l
        </label>
        <input type="hidden" :name="inputName + '[next_photo][id]'" v-model="photo.next_photo.id">
        <input type="number" class="form-control" :name="inputName + '[next_photo][amount]'"
               placeholder="Enter price" v-model="photo.next_photo.amount" step="0.01">
        <small v-if="errors[errorName + '.next_photo.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.next_photo.amount']">{{ error }}</p>
        </small>
      </div>
    </div>
  </div>
</template>
<script>
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      photo: {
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