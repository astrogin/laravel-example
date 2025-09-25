<template>
  <div>
    <form method="post" :action="this.getUpdateCostsPath()">
      <csrf />
      <input type="hidden" name="_method" value="patch">
      <b-tabs pills card>
        <b-tab title="Regional Prices" active>
          <division :division="data.regional.divisions.solo"
                    inputName="regional[divisions][solo]"
                    errorName="regional.divisions.solo">
            <h5 slot="title" class="mb-5">Solos (per entry)</h5>
          </division>
          <division :division="data.regional.divisions.duet_trio"
                    inputName="regional[divisions][duet_trio]"
                    errorName="regional.divisions.duet_trio">
            <h5 slot="title" class="mb-5">Duet / Trios (per entry)</h5>
          </division>
          <division :division="data.regional.divisions.small_group"
                    inputName="regional[divisions][small_group]"
                    errorName="regional.divisions.small_group">
            <h5 slot="title" class="mb-5">Small Group (per entry)</h5>
          </division>
          <division :division="data.regional.divisions.large_group"
                    inputName="regional[divisions][large_group]"
                    errorName="regional.divisions.large_group">
            <h5 slot="title" class="mb-5">Large Group (per entry)</h5>
          </division>
          <division :division="data.regional.divisions.line"
                    inputName="regional[divisions][line]"
                    errorName="regional.divisions.line">
            <h5 slot="title" class="mb-5">Line (per entry)</h5>
          </division>
          <division :division="data.regional.divisions.mega_line"
                    inputName="regional[divisions][mega_line]"
                    errorName="regional.divisions.mega_line">
            <h5 slot="title" class="mb-5">Mega Line (per entry)</h5>
          </division>
          <media
            :media="data.regional.media"
            inputName="regional[media]"
            errorName="regional.media" />
          <photo
            :photo="data.regional.photo"
            inputName="regional[photo]"
            errorName="regional.photo" />
          <title-form
            :title="data.regional.title"
            inputName="regional[title]"
            errorName="regional.title" />
          <time-form
            :cost="data.regional.time"
            inputName="regional[time]"
            errorName="regional.time" />
        </b-tab>
        <b-tab title="Final Prices">
          <division :division="data.final.divisions.solo"
                    inputName="final[divisions][solo]"
                    errorName="final.divisions.solo">
            <h5 slot="title" class="mb-5">Solos (per entry)</h5>
          </division>
          <division :division="data.final.divisions.duet_trio"
                    inputName="final[divisions][duet_trio]"
                    errorName="final.divisions.duet_trio">
            <h5 slot="title" class="mb-5">Duet / Trios (per entry)</h5>
          </division>
          <division :division="data.final.divisions.small_group"
                    inputName="final[divisions][small_group]"
                    errorName="final.divisions.small_group">
            <h5 slot="title" class="mb-5">Small Group (per entry)</h5>
          </division>
          <division :division="data.final.divisions.large_group"
                    inputName="final[divisions][large_group]"
                    errorName="final.divisions.large_group">
            <h5 slot="title" class="mb-5">Large Group (per entry)</h5>
          </division>
          <division :division="data.final.divisions.line"
                    inputName="final[divisions][line]"
                    errorName="final.divisions.line">
            <h5 slot="title" class="mb-5">Line (per entry)</h5>
          </division>
          <division :division="data.final.divisions.mega_line"
                    inputName="final[divisions][mega_line]"
                    errorName="final.divisions.mega_line">
            <h5 slot="title" class="mb-5">Mega Line (per entry)</h5>
          </division>
          <media
            :media="data.final.media"
            inputName="final[media]"
            errorName="final.media" />
          <photo
            :photo="data.final.photo"
            inputName="final[photo]"
            errorName="final.photo" />
          <title-form
            :title="data.final.title"
            inputName="final[title]"
            errorName="final.title" />
          <time-form
            :cost="data.final.time"
            inputName="final[time]"
            errorName="final.time" />
        </b-tab>
      </b-tabs>
      <button type="submit" class="btn btn-success">Submit</button>
    </form>
  </div>
</template>
<script>
  import Division from './Division.vue';
  import Media from './Media.vue';
  import Photo from './Photo.vue';
  import TitleForm from './Title.vue';
  import TimeForm from './Time.vue';
  import csrf from '../../Csrf.vue';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      costs: {
        required: true,
      }
    },
    components: {
      csrf,
      Division,
      Media,
      Photo,
      TitleForm,
      TimeForm,
    },
    created() {
      console.log(this.costs);
      this.setCosts(this.costs);
      console.log('data', this.data)
    },
    methods: {
      ...mapActions({
        setCosts: 'cost/setCosts',
      }),
      getUpdateCostsPath() {
        return this.$store.getters['paths/costs/updateCosts'];
      }
    },
    computed: {
      ...mapGetters({
        data: 'cost/getCosts'
      }),
    },
  }
</script>