<template>
  <div>
    <div class="mt-4 mb-4">
      <b-btn v-b-toggle.collapse1 variant="info" class="text-white">Show Aliases</b-btn>
      <b-collapse id="collapse1" class="mt-2">
        <b-card>
          <aliases />
        </b-card>
      </b-collapse>
    </div>
    <form @submit.prevent="submit" :action="getUpdateTemplatePath(template.id)" method="post">
      <csrf />
      <input type="hidden" name="_method" value="patch">
      <div class="form-group col-md-5 d-inline-block">
        <label for="template_name"><strong>Template Name</strong></label>
        <input type="text" class="form-control" id="template_name" :class="{'border-danger': errors.name}"
               v-model="data.name" placeholder="Template Name" name="name" maxlength="255" required>
        <small v-if="errors.name" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.name">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="template_subject">Template Subject</label>
        <input type="text" class="form-control" id="template_subject" :class="{'border-danger': errors.subject}"
               v-model="data.subject" placeholder="Template Subject" name="subject" maxlength="255">
        <small v-if="errors.subject" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.subject">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="template_description">Template Description</label>
        <input type="text" class="form-control" id="template_description" :class="{'border-danger': errors.description}"
               v-model="data.description" placeholder="Template Description" name="description" maxlength="255">
        <small v-if="errors.description" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.description">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="sender_name">Sender's Name</label>
        <input type="text" class="form-control" id="sender_name" :class="{'border-danger': errors.sender_name}"
               v-model="data.sender_name" placeholder="Sender's Name" name="sender_name" maxlength="255">
        <small v-if="errors.sender_name" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.sender_name">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="sender_address">Sender's Address</label>
        <input type="text" class="form-control" id="sender_address" :class="{'border-danger': errors.sender_address}"
               v-model="data.sender_address" placeholder="Sender's Address" name="sender_address" maxlength="255">
        <small v-if="errors.sender_address" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.sender_address">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="bcc_address">Bcc's Address</label>
        <input type="text" class="form-control" id="bcc_address" v-model="data.bcc_address" maxlength="255"
               :class="{'border-danger': errors.bcc_address}" placeholder="Bcc's Address" name="bcc_address">
        <small v-if="errors.bcc_address" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.bcc_address">{{ error }}</p>
        </small>
      </div>
      <div class="mb-5">
        <recipient-address :addresses="data.recipient_addresses" />
      </div>
      <quill-editor v-model="data.template" />
      <small v-if="errors.template" class="form-text text-danger">
        <p class="mb-0 float-left" v-for="error in errors.template">{{ error }}</p>
      </small>
      <input type="hidden" name="template" v-model="data.template">
      <div class="w-100">
        <button class="btn btn-lg btn-success mt-4">Send</button>
      </div>
    </form>
  </div>
</template>
<script>
  import csrf from '../../Csrf.vue';
  import Aliases from './Aliases.vue';
  import RecipientAddress from './RecipientAddress.vue';
  import {mapGetters, mapActions} from 'vuex';
  /**wysiwyg**/
  import 'quill/dist/quill.core.css'
  import 'quill/dist/quill.snow.css'
  import 'quill/dist/quill.bubble.css'

  import {quillEditor} from 'vue-quill-editor'


  export default {
    props: {
      template: {
        type: Object,
        required: true
      }
    },
    components: {
      csrf,
      Aliases,
      RecipientAddress,
      quillEditor,
    },
    mounted() {
      this.setTemplate(this.template);
    },
    methods: {
      ...mapActions({
        setTemplate: 'emailTemplate/setTemplate',
      }),
      getUpdateTemplatePath(id) {
        return this.$store.getters['paths/template/updateTemplate'](id)
      },
      submit(e) {
        $(e.target).find(":input").filter(function () {
          return !this.value;
        }).attr("disabled", "disabled");
        e.target.submit();
      },
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
        data: 'emailTemplate/getData'
      }),
    },
  }
</script>