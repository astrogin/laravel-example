<template>
  <div>
    <div class="table-responsive">
      <b-table hover :items="parsedEvents" :fields="fields">
        <template slot="location" slot-scope="row">
          <a v-if="isAdmin" :href="getEditEventPath(row.item.id)">{{ row.value }}</a>
          <p v-if="isUser">{{ row.value }}</p>
        </template>
        <template slot="address" slot-scope="row">
          {{ row.value.full_address }}
        </template>
        <template slot="actions" slot-scope="row">
          <b-button size="sm" @click.stop="row.toggleDetails" class="mr-2">
            {{ row.detailsShowing ? 'Hide' : 'Show'}} Actions
          </b-button>
        </template>
        <template slot="row-details" slot-scope="row">
          <div v-if="isUser && !row.item.reservations.length && !row.item.passed" class="d-inline-block">
            <a :href="getReservePerformancesPath(row.item.id)" class="btn btn-primary">Reserve performances</a>
          </div>
          <div v-if="
          isUser &&
          row.item.reservations.length &&
          !row.item.passed &&
          !row.item.is_free_reserve_slots" class="d-inline-block">
            <a :href="getCreatePerformancesPath(row.item.id)" class="btn btn-primary">Add performances</a>
          </div>
          <div v-if="!row.item.passed && row.item.is_free_reserve_slots">Reserved performances limit reached</div>
        </template>
      </b-table>
    </div>
  </div>
</template>
<script>
  import {mapGetters} from 'vuex';

  export default {
    props: {
      events: {
        required: true,
      },
    },
    data () {
      return {
        parsedEvents: [],
        fields: ['id', 'location', 'max_performances', 'status', 'address', 'begin', 'end', 'deadline', 'actions'],
      }
    },
    mounted() {
      let self = this;
      console.log(this.events);
      this.events.forEach(function (event) {
        self.parsedEvents.push({
          id: event.id,
          location: event.location_name,
          max_performances: event.max_performances_count,
          address: event.event_address,
          begin: event.start_date,
          end: event.end_date,
          reservations: event.reservations,
          deadline: event.deadline,
          passed: event.passed,
          status: event.passed ? 'Passed' : 'Active',
          _showDetails: true,
        });
      })
    },
    methods: {
      getEditEventPath(id) {
        return this.$store.getters['paths/event/editEvent'](id);
      },
      getReservePerformancesPath(id) {
        return this.$store.getters['paths/event/reservePerformances'](id);
      },
      getCreatePerformancesPath(id) {
        return this.$store.getters['paths/event/createPerformances'](id);
      }
    },
    computed: {
      ...mapGetters({
        isAdmin: 'user/isAdmin',
        isUser: 'user/isUser',
      }),
    },
  }
</script>