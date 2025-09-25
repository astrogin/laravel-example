<template>
  <div>
    <div class="table-responsive">
      <b-table hover :items="payment" :fields="fields">
        <template slot="show_details" slot-scope="row">
          <b-button size="sm" @click="row.toggleDetails" class="mr-2">
            {{ row.detailsShowing ? 'Hide' : 'Show'}} Details
          </b-button>
        </template>
        <template slot="row-details" slot-scope="row">
          <div>
            <b-card>
              <b-row class="mb-2">
                <b-col sm="3" class="text-sm-right"><b>Event:</b></b-col>
                <b-col><a :href="getEditEventPath(row.item.event.id)">{{ row.item.event.location_name }}</a></b-col>
                <b-col v-if="row.item.performances.length" sm="15" class="text-sm-right"><b>Performances:</b></b-col>
                <b-col v-if="row.item.performances.length">
                  <div v-for="performance in row.item.performances">
                    <a :href="getShowPerformancePath(performance.id)">{{ performance.name }} </a>
                  </div>
                </b-col>
              </b-row>
              <b-button size="sm" @click="row.toggleDetails">Hide Details</b-button>
            </b-card>
          </div>
        </template>
      </b-table>
    </div>
  </div>
</template>
<script>
  export default {
    props: {
      payments: {
        required: true,
      }
    },
    data() {
      return {
        fields: ['id', 'reason', 'status', 'amount', 'payment_date', 'show_details'],
        payment: [],
      }
    },
    created() {
      this.payment = this.payments;
    },
    methods: {
      getShowPerformancePath(id) {
        return this.$store.getters['paths/event/showPerformances'](id);
      },
      getEditEventPath(id) {
        return this.$store.getters['paths/event/editEvent'](id);
      },
    }
  }
</script>