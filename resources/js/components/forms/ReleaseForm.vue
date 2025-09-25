<template>
  <div>
    <div :class="{'border-danger': errors.description}" class="border">
      <quill-editor v-model="description" />
    </div>
    <small v-if="errors['description']" class="form-text text-danger">
      <p class="mb-0 float-left" v-for="error in errors['description']">{{ error }}</p>
    </small>
    <input type="hidden" name="description" v-model="description">
  </div>
</template>
<script>
  import {mapGetters, mapActions} from 'vuex';
  import 'quill/dist/quill.core.css'
  import 'quill/dist/quill.snow.css'
  import 'quill/dist/quill.bubble.css'

  import {quillEditor} from 'vue-quill-editor'

  export default {
    props: {
      content: {
        required: true,
      }
    },
    components: {
      quillEditor
    },
    data() {
      return {
        description: ''
      }
    },
    mounted() {
      this.description = this.content;
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>