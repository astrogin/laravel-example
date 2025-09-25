<template>
  <div>
    <div class="table-responsive">
      <b-table :items="parsedStudios" :fields="fields">
        <template slot="studio_name" slot-scope="row">
          <a :href="getShowStudioPath(row.item.id)">
            {{ row.value }}
          </a>
        </template>
        <template slot="owner" slot-scope="row">
          <p v-for="staff in row.value">
            {{staff.first_name}} {{staff.last_name}}
          </p>
        </template>
        <template slot="phone" slot-scope="row">
          <p v-for="contact in row.value">
            {{contact.type.replace('_', ' ')}} {{contact.phone}}
          </p>
        </template>
        <template slot="show_actions" slot-scope="row">
          <b-button size="sm" @click.stop="row.toggleDetails" class="mr-2">
            {{ row.detailsShowing ? 'Hide' : 'Show'}} Actions
          </b-button>
        </template>
        <template slot="row-details" slot-scope="row">
          <a :href="getAddStudentPath(row.item.id)" class="btn btn-primary text-white">
            Add Students
          </a>
          <a :href="getShowStudentsPath(row.item.id)" class="btn btn-primary text-white">
            Show Students
          </a>
          <div class="d-inline-block">
            <form class="d-block" :action="getCreateUserPath(row.item.id)"
                  method="post" :id="'new_user_' + row.item.id">
              <csrf />
              <button type="submit" class="btn btn-primary text-white"
                      :form="'new_user_' + row.item.id">
                Invite Studio
              </button>
            </form>
          </div>
          <a href="#" class="btn btn-primary text-white">
            Payments
          </a>
          <a :href="getShowEventsPath(row.item.id)" class="btn btn-primary text-white">
            Events
          </a>
          <a href="#" class="btn btn-primary text-white">
            Add Studio to Event
          </a>
          <div class="d-inline-block">
            <form class="d-block"
                  :action="getDeleteStudioPath(row.item.id)"
                  method="post" :id="'delete_' + row.item.id">
              <csrf />
              <input type="hidden" name="_method" value="delete">
              <button type="submit" class="btn btn-danger" :form="'delete_' + row.item.id">
                Delete Studio
              </button>
            </form>
          </div>
        </template>
      </b-table>
    </div>
  </div>
</template>
<script>
  import csrf from '../../Csrf.vue';

  export default {
    props: {
      studios: {
        type: String,
        required: true,
      }
    },
    components: {
      csrf
    },
    data() {
      return {
        parsedStudios: [],
        fields: ['id', 'studio_name', 'studio_email', 'letter_code', 'owner', 'phone', 'show_actions']
      }
    },
    mounted() {
      let self = this;
      JSON.parse(this.studios).forEach(function (item) {
        self.parsedStudios.push({
          id: item.id,
          studio_name: item.name,
          studio_email: item.email,
          letter_code: item.letter_code,
          owner: item.staff,
          phone: item.contacts,
          address: item.address,
          _showDetails: true,
        })
      });
    },
    methods: {
      getShowStudioPath(id) {
        return this.$store.getters['paths/studio/showStudio'](id);
      },
      getAddStudentPath(id) {
        return this.$store.getters['paths/studio/addStudent'](id);
      },
      getShowStudentsPath(id) {
        return this.$store.getters['paths/studio/showStudents'](id);
      },
      getCreateUserPath(id) {
        return this.$store.getters['paths/studio/createUserForStudio'](id);
      },
      getDeleteStudioPath(id) {
        return this.$store.getters['paths/studio/deleteStudio'](id);
      },
      getShowEventsPath(id) {
        return this.$store.getters['paths/studio/showEvents'](id);
      }
    },
  }
</script>