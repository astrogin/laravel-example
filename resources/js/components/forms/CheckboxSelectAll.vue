<template>
  <div class="form-group form-check">
    <input @click="selectAll" :class="'form-check-input ' + checkboxClass" type="checkbox">
  </div>
</template>
<script>
  export default {
    props: {
      checkboxClass: {
        type: String,
        required: true,
      }
    },
    data() {
      return {
        selected: false,
      }
    },
    methods: {
      selectAll() {
        let checkboxClass = '.' + this.checkboxClass;
        let self = this;
        self.selected = !self.selected;
        $(checkboxClass).prop('checked', self.selected);
      }
    }
  }
</script>
<style scoped>
  input {
    bottom: 0;
  }
</style>
