<template>
  <div class="d-inline-block">
    <button @click="hide" type="button" class="btn btn-sm btn-info popover-button" ref="popover" data-toggle="popover"
            :data-content="info">
      {{ changeableName }}
    </button>
  </div>
</template>
<script>
  export default {
    props: {
      info: {
        type: String,
        required: true,
      },
      name: {
        type: String,
        required: true,
      }
    },
    data() {
      return {
        changeableName: this.name,
        active: false
      }
    },
    mounted() {
      $(this.$refs.popover).popover({
        container: 'body'
      })
    },
    methods: {
      hide() {
        if (this.active) {
          this.changeableName = this.name;
          this.active = false;
        } else {
          this.active = true;
          this.changeableName = 'click to hide';
        }
      }
    }
  }
</script>