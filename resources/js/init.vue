<template>
  <div>
  </div>
</template>
<script>
  import {mapActions} from 'vuex';

  export default {
    props: {
      user: {
        type: String,
        required: false,
      },
      csrf: {
        type: String,
        required: true,
      },
      errors: {
        required: false
      },
      oldInput: {
        required: false
      },
    },
    created() {
      console.log('errors', this.errors);
      console.log('old input', this.oldInput);
      this.initCSRF(this.csrf);
      this.setUser(this.user);
      this.initErrors(this.errors);
      this.initOldInput(this.oldInput);
    },
    methods: {
      ...mapActions({
        setUser: 'user/setUser',
        initCSRF: 'csrf/init',
        initErrors: 'error/init',
        initOldInput: 'input/init',
      }),
    }
  }
</script>