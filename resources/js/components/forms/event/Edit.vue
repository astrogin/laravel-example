<template>
  <div>
    <h2>Edit Event</h2>
    <div class="col-md-6 d-inline-block">
      <form :action="getUpdateEventPath(data.id)" method="post">
        <csrf />
        <input type="hidden" name="_method" value="patch">
        <input type="hidden" name="event[id]" v-model="data.id">
        <div class="form-group mt-3">
          <label for="location">
            <strong>Location</strong>
          </label>
          <input type="text" class="form-control" name="event[location_name]" id="location"
                 :class="{'border-danger': errors['event.location_name']}"
                 placeholder="Enter location" v-model="data.location_name">
          <small v-if="errors['event.location_name']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['event.location_name']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label><strong>Event Address</strong></label>
          <address-auto-complete input-name="event_address" :default-address="data.event_address" />
        </div>
        <div class="form-group">
          <label><strong>Event Manager</strong></label>
          <event-managers :managers="managers" :default-manager="data.manager" />
        </div>
        <div class="form-group">
          <label><strong>Event start date</strong></label>
          <date-picker :bootstrap-styling="true" name="event[start_date]" id="event_start_date"
                       :class="{'border-danger': errors['event.start_date']}"
                       format="MM-dd-yyyy" placeholder="Event start date" v-model="data.start_date" />
          <small v-if="errors['event.start_date']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['event.start_date']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label><strong>Event end date</strong></label>
          <date-picker :bootstrap-styling="true" name="event[end_date]" id="event_end_date"
                       :class="{'border-danger': errors['event.end_date']}"
                       format="MM-dd-yyyy" placeholder="Event end date" v-model="data.end_date" />
          <small v-if="errors['event.end_date']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['event.end_date']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label for="solos_per_student"><strong>Number of solos per student:</strong></label>
          <input type="number" class="form-control" name="event[student_solos_count]"
                 :class="{'border-danger': errors['event.student_solos_count']}"
                 id="solos_per_student" placeholder="Number of solos per student"
                 v-model="data.student_solos_count" min="0" max="999999" step="1" value="1">
          <small v-if="errors['event.student_solos_count']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['event.student_solos_count']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group">
          <label for="max_performances"><strong>Maximum performances:</strong></label>
          <input type="number" class="form-control" name="event[max_performances_count]"
                 :class="{'border-danger': errors['event.max_performances_count']}"
                 id="max_performances" placeholder="Maximum performances"
                 v-model="data.max_performances_count" min="0" max="999999" step="1" value="1">
          <small v-if="errors['event.max_performances_count']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['event.max_performances_count']">{{ error }}</p>
          </small>
        </div>
        <div class="form-group form-check">
          <input type="checkbox" class="form-check-input" name="event[finals]" id="finals"
                 :checked="data.finals">
          <label class="form-check-label" for="finals">Finals</label>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
      </form>
    </div>
  </div>
</template>
<script>
  import EventManagers from './Managers.vue';
  import csrf from '../../Csrf.vue';
  import DatePicker from 'vuejs-datepicker';
  import AddressAutoComplete from '../AddressAutoComplete.vue';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      managers: {
        required: true,
      },
      event: {
        required: true,
      }
    },
    components: {
      EventManagers,
      DatePicker,
      csrf,
      AddressAutoComplete,
    },
    created() {
      console.log(this.event);
      this.setEvent(this.event);
    },
    methods: {
      ...mapActions({
        setEvent: 'event/setEvent',
      }),
      getUpdateEventPath(id) {
        return this.$store.getters['paths/event/editEvent'](id);
      }
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
        data: 'event/getEvent'
      }),
    },
  }
</script>