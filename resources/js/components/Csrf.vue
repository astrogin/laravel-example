<template>
  <div>
    <input type="hidden" name="_token" :value="csrf">
  </div>
</template>
<script>
  import {mapGetters} from 'vuex';

  export default {
    computed: {
      ...mapGetters({
        csrf: 'csrf/getCSRF',
      }),
    },
  }
</script>