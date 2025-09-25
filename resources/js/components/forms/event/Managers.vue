<template>
  <div>
    <div>
      <input @click="cleanManagerData" type="checkbox" id="newManager" name="event[manager][new]" v-model="newManager">
      <label for="newManager">New manager?</label>
    </div>
    <div v-if="!newManager">
      <b-form-select @change="changeManager" v-model="selected" :options="filteredManagers" class="mb-3" />
    </div>
    <div v-if="newManager || existedManager">
      <input type="hidden" name="event[manager][id]" v-model="id">
      <div class="form-group">
        <label for="manager_name">Manager Name</label>
        <input type="text" class="form-control" :class="{'border-danger': errors['event.manager.name']}"
               id="manager_name" placeholder="Enter name" v-model="name" :disabled="existedManager && !newManager">
        <small v-if="errors['event.manager.name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['event.manager.name']">{{ error }}</p>
        </small>
        <input type="hidden" name="event[manager][name]" v-model="name">
      </div>
      <div class="form-group">
        <label for="manager_email">Manager Email</label>
        <input type="email" class="form-control" :class="{'border-danger': errors['event.manager.email']}"
               id="manager_email" placeholder="Enter email" v-model="email" :disabled="existedManager && !newManager">
        <small v-if="errors['event.manager.email']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['event.manager.name']">{{ error }}</p>
        </small>
        <input type="hidden" name="event[manager][email]" v-model="email">
      </div>
      <div class="form-group">
        <label>Manager Phone</label>
        <vue-tel-input v-model="phone" :disabled="existedManager && !newManager"
                       :class="{'border-danger': errors['event.manager.email']}" />
        <small v-if="errors['event.manager.phone']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['event.manager.phone']">{{ error }}</p>
        </small>
        <input type="hidden" name="event[manager][phone]" v-model="phone">
      </div>
    </div>
  </div>
</template>
<script>
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      managers: {
        required: true,
      },
      defaultManager: {
        required: false,
        default: null,
      }
    },
    data() {
      return {
        filteredManagers: [],
        selected: '',
        newManager: false,
        existedManager: false,
        phone: '',
        name: '',
        email: '',
        id: '',
      }
    },
    created() {
      let self = this;
      if (Array.isArray(this.managers) && this.managers.length) {
        this.managers.forEach(function (value) {
          self.filteredManagers.push({
            value: {id: value.id, phone: value.phone, email: value.email, name: value.name},
            text: value.name
          });
        });
      }
      if (Array.isArray(this.managers) && !this.managers.length) {
        this.newManager = true;
      }
      if (this.defaultManager) {
        this.selected = {
          id: this.defaultManager.id,
          phone: this.defaultManager.phone,
          email: this.defaultManager.email,
          name: this.defaultManager.name,
        };
        this.id = this.defaultManager.id;
        this.phone = this.defaultManager.phone;
        this.name = this.defaultManager.name;
        this.email = this.defaultManager.email;
        this.existedManager = true;
        this.newManager = false;
        if (
          this.errors['event.manager.name'] ||
          this.errors['event.manager.phone'] ||
          this.errors['event.manager.email']
        ) {
          this.existedManager = false;
          this.newManager = true;
        }
      }
    },
    methods: {
      ...mapActions({
        cleanErrors: 'error/clean',
      }),
      changeManager(manager) {
        this.phone = manager.phone;
        this.name = manager.name;
        this.email = manager.email;
        this.existedManager = true;
        this.newManager = false;
        this.cleanErrors(['event.manager.name', 'event.manager.phone', 'event.manager.email'])
      },
      cleanManagerData() {
        this.phone = '';
        this.name = '';
        this.email = '';
        this.existedManager = false;
        this.newManager = true;
      },
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>
