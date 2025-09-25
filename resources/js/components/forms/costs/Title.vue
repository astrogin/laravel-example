<template>
  <div>
    <div class="form-group mb-3">
      <h5 class="mb-5">* Title</h5>
      <div class="col-sm-5 d-inline-block">
        <label>
          Pre-Registered
        </label>
        <input type="hidden" :name="inputName + '[pre_registered][id]'" v-model="title.pre_registered.id">
        <input type="number" class="form-control" :name="inputName + '[pre_registered][amount]'"
               placeholder="Enter price" v-model="title.pre_registered.amount" step="0.01">
        <small v-if="errors[errorName + '.pre_registered.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.pre_registered.amount']">{{ error }}</p>
        </small>
      </div>
      <div class="col-sm-5 d-inline-block">
        <label>
          On-Site
        </label>
        <input type="hidden" :name="inputName + '[on_site][id]'" v-model="title.on_site.id">
        <input type="number" class="form-control" :name="inputName + '[on_site][amount]'"
               placeholder="Enter price" v-model="title.on_site.amount" step="0.01">
        <small v-if="errors[errorName + '.on_site.amount']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors[errorName + '.on_site.amount']">{{ error }}</p>
        </small>
      </div>
    </div>
  </div>
</template>
<script>
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      title: {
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
