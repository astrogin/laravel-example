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
    <form @submit.prevent="submit" :action="getStoreTemplatePath()" method="post">
      <csrf />
      <div class="form-group col-md-5 d-inline-block">
        <label for="template_name"><strong>Template Name</strong></label>
        <input type="text" class="form-control" :class="{'border-danger': errors.name}" id="template_name"
               placeholder="Template Name" name="name" v-model="data.name" maxlength="255" required>
        <small v-if="errors.name" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.name">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="template_subject">Template Subject</label>
        <input type="text" class="form-control" :class="{'border-danger': errors.subject}" id="template_subject"
               placeholder="Template Subject" name="subject" v-model="data.subject" maxlength="255">
        <small v-if="errors.subject" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.subject">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="template_description">Template Description</label>
        <input type="text" class="form-control" :class="{'border-danger': errors.description}" id="template_description"
               placeholder="Template Description" name="description" v-model="data.description" maxlength="255">
        <small v-if="errors.description" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.description">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="sender_name">Sender's Name</label>
        <input type="text" class="form-control" :class="{'border-danger': errors.sender_name}" id="sender_name"
               placeholder="Sender's Name" name="sender_name" v-model="data.sender_name" maxlength="255">
        <small v-if="errors.sender_name" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.sender_name">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="sender_address">Sender's Address</label>
        <input type="text" class="form-control" :class="{'border-danger': errors.sender_address}" id="sender_address"
               placeholder="Sender's Address" name="sender_address" v-model="data.sender_address" maxlength="255">
        <small v-if="errors.sender_address" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.sender_address">{{ error }}</p>
        </small>
      </div>
      <div class="form-group col-md-5 d-inline-block">
        <label for="bcc_address">Bcc's Address</label>
        <input type="text" class="form-control" :class="{'border-danger': errors.bcc_address}" id="bcc_address"
               placeholder="Bcc's Address" name="bcc_address" v-model="data.bcc_address" maxlength="255">
        <small v-if="errors.bcc_address" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors.bcc_address">{{ error }}</p>
        </small>
      </div>
      <div class="mb-5">
        <recipient-address :addresses="data.recipient_addresses" />
      </div>
      <quill-editor v-model="data.template" required/>
      <small v-if="errors.template" class="form-text text-danger">
        <p class="mb-0 float-left" v-for="error in errors.template">{{ error }}</p>
      </small>
      <input type="hidden" name="template" v-model="data.template">
      <button class="btn btn-lg btn-success mt-4">Send</button>
    </form>

  </div>
</template>
<script>
  import csrf from '../../Csrf.vue';
  import Aliases from './Aliases.vue';
  import RecipientAddress from './RecipientAddress.vue';
  import {mapGetters, mapActions} from 'vuex';

  import 'quill/dist/quill.core.css'
  import 'quill/dist/quill.snow.css'
  import 'quill/dist/quill.bubble.css'

  import {quillEditor} from 'vue-quill-editor'

  export default {
    components: {
      csrf,
      Aliases,
      RecipientAddress,
      quillEditor,
    },
    mounted() {
      this.setTemplate();
    },
    methods: {
      ...mapActions({
        setTemplate: 'emailTemplate/setTemplate',
      }),
      getStoreTemplatePath() {
        return this.$store.getters['paths/template/storeTemplate']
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