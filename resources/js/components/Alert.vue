<template>
  <div>
    <notifications group="form-alert"
                   position="top center"
                   :max="3"
                   :width="400" />
  </div>
</template>
<script>
  export default {
    props: {
      session: {
        required: true,
      },
      errors: {
        required: true,
      }
    },
    mounted() {
      console.log(this.session);
      if (this.session.error) {
        this.$notify({
          group: 'form-alert',
          title: 'Error',
          text: this.session.error,
          type: 'error'
        });
      }

      if (!$.isEmptyObject(this.errors)) {
        this.$notify({
          group: 'form-alert',
          title: 'Error',
          text: 'The given data was invalid.',
          type: 'error'
        });
      }

      if ($.isEmptyObject(this.errors) && this.session.success) {
        this.$notify({
          group: 'form-alert',
          title: 'Success',
          text: this.session.success,
          type: 'success'
        });
      }
    }
  }
</script>
