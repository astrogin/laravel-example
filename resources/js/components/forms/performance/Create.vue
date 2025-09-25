<template>
  <div class="text-center">
    <form :action="getStorePerformancePath(performance.event.id)" method="post">
      <csrf />
      <div class="form-group">
        <label for="name"><h3>Performance Name</h3></label>
        <input type="text" class="form-control" name="performance[name]" v-model="data.name"
               :class="{'border-danger': errors['performance.name']}" id="name" placeholder="Performance Name">
        <small v-if="errors['performance.name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['performance.name']">
            {{ error }}
          </p>
        </small>
      </div>
      <div>
        <h3>Add Students to Performance</h3>
        <add-students :students="data.students"
                      :classifications="performance.student.classifications"
                      :studioStudents="performance.student.students"
                      inputName="performance[students]"
                      errorName="performance.students"
                      @toggleStudent="toggleStudent" />
      </div>
      <div class="mt-5">
        <div class="col-md-2 d-inline-block">
          <label for="divisions"><h5>Divisions</h5></label>
          <select name="performance[division]" class="custom-select" id="divisions" v-model="data.division"
                  :class="{'border-danger': errors['performance.division']}">
            <option v-for="(division, index) in performance.divisions" :value="division.id">
              {{ division.name }}
            </option>
          </select>
          <small v-if="errors['performance.division']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['performance.division']">
              {{ error }}
            </p>
          </small>
        </div>
        <div v-if="showTitle" class="col-md-2 d-inline-block">
          <label for="titles"><h5>Titles</h5></label>
          <select @change="toggleTitle" name="performance[title][necessary]" class="custom-select" id="titles"
                  v-model="data.title.necessary"
                  :class="{'border-danger': errors['performance.title']}">
            <option v-for="(title, index) in addTitle" :value="title.value">
              {{ title.name }}
            </option>
          </select>
          <small v-if="errors['performance.title']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['performance.title']">
              {{ error }}
            </p>
          </small>
          <select v-if="showTitleValues" name="performance[title][id]" class="custom-select"
                  v-model="data.title.id"
                  :class="{'border-danger': errors['performance.title']}">
            <option v-for="(title, index) in titles" :value="title.id">
              {{ title.name }}
            </option>
          </select>
        </div>
        <div class="col-md-2 d-inline-block">
          <label for="categories"><h5>Category</h5></label>
          <select name="performance[category]" class="custom-select" id="categories" v-model="data.category"
                  :class="{'border-danger': errors['performance.category']}">
            <option v-for="(category, index) in performance.categories" :value="category.id">
              {{ category.name }}
            </option>
          </select>
          <small v-if="errors['performance.category']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['performance.category']">
              {{ error }}
            </p>
          </small>
        </div>
        <div class="col-md-2 d-inline-block">
          <label for="categories"><h5>Performance run time</h5></label>
          <div class="d-inline-block">
            <label for="run-time-minutes">Minutes</label>
            <input class="form-control" type="number" name="performance[run_time][minutes]"
                   :class="{'border-danger': errors['performance.run_time.minutes']}"
                   id="run-time-minutes" min="1" max="60" step="1" v-model="data.run_time.minutes">
            <small v-if="errors['performance.run_time.minutes']" class="form-text text-danger">
              <p class="mb-0 float-left" v-for="error in errors['performance.run_time.minutes']">
                {{ error }}
              </p>
            </small>
          </div>
          <div class="d-inline-block">
            <label for="run-time-seconds">Seconds</label>
            <input class="form-control" type="number" name="performance[run_time][seconds]"
                   :class="{'border-danger': errors['performance.run_time.seconds']}"
                   min="1" max="60" step="1" id="run-time-seconds" v-model="data.run_time.seconds">
            <small v-if="errors['performance.run_time.seconds']" class="form-text text-danger">
              <p class="mb-0 float-left" v-for="error in errors['performance.run_time.seconds']">
                {{ error }}
              </p>
            </small>
          </div>
        </div>
        <div class="col-md-2 d-inline-block">
          <label for="categories"><h5>Extra Time</h5></label>
          <select name="performance[extra_time]" class="custom-select" id="extra_time" v-model="data.extra_time"
                  :class="{'border-danger': errors['performance.extra_time']}">
            <option v-for="(extraTime, index) in extraTimes" :value="extraTime.id">
              {{ extraTime.name }}
            </option>
          </select>
          <small v-if="errors['performance.extra_time']" class="form-text text-danger">
            <p class="mb-0 float-left" v-for="error in errors['performance.extra_time']">
              {{ error }}
            </p>
          </small>
        </div>
      </div>
      <div class="mt-3">
        <div class="col-md-5 d-inline-block align-top">
          <h5>Accommodations</h5>
          <div class="custom-control custom-radio d-inline-block mr-2">
            <input @click="showAccommodations = true; data.accommodation.necessary = true"
                   type="radio" id="accommodation-yes" value="1" name="performance[accommodation][necessary]"
                   class="custom-control-input" :checked="+data.accommodation.necessary">
            <label class="custom-control-label" for="accommodation-yes">Yes</label>
          </div>
          <div class="custom-control custom-radio d-inline-block">
            <input @click="showAccommodations = false; data.accommodation.necessary = false"
                   type="radio" id="accommodation-no" value="0" name="performance[accommodation][necessary]"
                   class="custom-control-input" :checked="!+data.accommodation.necessary">
            <label class="custom-control-label" for="accommodation-no">No</label>
          </div>
          <div v-if="showAccommodations">
            <div>
              <label>When can the entry perform : </label>
              <textarea class="form-control" rows="4" placeholder="Accommodation Detail"
                        :class="{'border-danger': errors['performance.accommodation.can_entry']}"
                        name="performance[accommodation][can_entry]" v-model="data.accommodation.can_entry">
              </textarea>
              <small v-if="errors['performance.accommodation.can_entry']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['performance.accommodation.can_entry']">
                  {{ error }}
                </p>
              </small>
            </div>
            <div>
              <label>When can't the entry perform: </label>
              <textarea class="form-control" rows="4" placeholder="Accommodation Detail"
                        :class="{'border-danger': errors['performance.accommodation.cant_entry']}"
                        name="performance[accommodation][cant_entry]" v-model="data.accommodation.cant_entry">
              </textarea>
              <small v-if="errors['performance.accommodation.cant_entry']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['performance.accommodation.cant_entry']">
                  {{ error }}
                </p>
              </small>
            </div>
          </div>
        </div>
        <div class="col-md-5 d-inline-block align-top">
          <h5>Need Props?</h5>
          <div class="custom-control custom-radio d-inline-block mr-2">
            <input @click="showProps = true; data.props.necessary = true" type="radio" id="props-yes"
                   name="performance[props][necessary]" value="1" class="custom-control-input"
                   :checked="+data.props.necessary">
            <label class="custom-control-label" for="props-yes">Yes</label>
          </div>
          <div class="custom-control custom-radio d-inline-block">
            <input @click="showProps = false; data.props.necessary = false" type="radio" id="props-down"
                   name="performance[props][necessary]" value="0" class="custom-control-input"
                   :checked="!+data.props.necessary">
            <label class="custom-control-label" for="props-down">No</label>
          </div>
          <div v-if="showProps">
            <div>
              <label>Props Detail: </label>
              <textarea class="form-control" rows="4" placeholder="Props Detail"
                        :class="{'border-danger': errors['performance.props.description']}"
                        name="performance[props][description]" v-model="data.props.description">
              </textarea>
              <small v-if="errors['performance.props.description']" class="form-text text-danger">
                <p class="mb-0 float-left" v-for="error in errors['performance.props.description']">
                  {{ error }}
                </p>
              </small>
            </div>
            <div class="mt-4 mb-5">
              <div class="d-inline-block float-right">
                <h5>How long to set up</h5>
                <div class="d-inline-block">
                  <label for="prop-minutes">Minutes</label>
                  <input class="form-control" type="number" name="performance[props][set_up][minutes]"
                         :class="{'border-danger': errors['performance.props.set_up.minutes']}"
                         id="prop-minutes" min="1" max="60" step="1" v-model="data.props.set_up.minutes">
                  <small v-if="errors['performance.props.set_up.minutes']" class="form-text text-danger">
                    <p class="mb-0 float-left" v-for="error in errors['performance.props.set_up.minutes']">
                      {{ error }}
                    </p>
                  </small>
                </div>
                <div class="d-inline-block">
                  <label for="prop-seconds">Seconds</label>
                  <input class="form-control" type="number" name="performance[props][set_up][seconds]"
                         :class="{'border-danger': errors['performance.props.set_up.seconds']}"
                         id="prop-seconds" min="1" max="60" step="1" v-model="data.props.set_up.seconds">
                  <small v-if="errors['performance.props.set_up.seconds']" class="form-text text-danger">
                    <p class="mb-0 float-left" v-for="error in errors['performance.props.set_up.seconds']">
                      {{ error }}
                    </p>
                  </small>
                </div>
              </div>
              <div class="d-inline-block float-left">
                <h5>How long to take down</h5>
                <div class="d-inline-block">
                  <label for="prop-minutes">Minutes</label>
                  <input class="form-control" type="number" name="performance[props][down][minutes]"
                         :class="{'border-danger': errors['performance.props.down.minutes']}"
                         id="prop-down-minutes" min="1" max="60" step="1" v-model="data.props.down.minutes">
                  <small v-if="errors['performance.props.down.minutes']" class="form-text text-danger">
                    <p class="mb-0 float-left" v-for="error in errors['performance.props.down.minutes']">
                      {{ error }}
                    </p>
                  </small>
                </div>
                <div class="d-inline-block">
                  <label for="prop-seconds">Seconds</label>
                  <input class="form-control" type="number" name="performance[props][down][seconds]"
                         :class="{'border-danger': errors['performance.props.down.seconds']}"
                         id="prop-up-seconds" min="1" max="60" step="1" v-model="data.props.down.seconds">
                  <small v-if="errors['performance.props.down.seconds']" class="form-text text-danger">
                    <p class="mb-0 float-left" v-for="error in errors['performance.props.down.seconds']">
                      {{ error }}
                    </p>
                  </small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</template>
<script>
  import AddStudents from '../student/AddStudents.vue';
  import csrf from '../../Csrf.vue';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      performance: {
        required: true
      }
    },
    components: {
      AddStudents,
      csrf
    },
    data() {
      return {
        showProps: false,
        propsValue: false,
        showAccommodations: false,
        showTitle: true,
        showTitleValues: false,
        extraTimes: [],
        addTitle: [
          {value: 0, name: 'No'},
          {value: 1, name: 'Yes'},
        ],
        titles: []
      }
    },
    mounted() {

    },
    created() {
      console.log(this.performance);
      this.setPerformance();
      this.titles = this.performance.titles;
      this.toggleTitle();
      this.extraTimes = this.performance.extra_times;
      this.extraTimes.unshift({name: 'No', id: 0});
    },
    methods: {
      ...mapActions({
        setPerformance: 'performance/setPerformance',
      }),
      getStorePerformancePath(id) {
        return this.$store.getters['paths/event/storePerformance'](id);
      },
      toggleStudent(students) {
        this.showTitle = students.length <= 1;
        self = this;
        if (this.showTitle) {
          let student = students[0];
          self.titles = [];
          this.performance.titles.forEach(function (value) {
            setTimeout(function () {
              let studentAge = parseInt(new Date(Date.now()).getFullYear() - new Date(student.birth_date).getFullYear());
              if (value.min_age <= studentAge && value.max_age >= studentAge) {
                self.titles.push(value);
              }
              self.showTitle = self.titles.length;
            }, 0)
          });
        }
      },
      toggleTitle() {
        this.showTitleValues = this.data.title.necessary;
      },
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
        data: 'performance/getPerformance',
      }),
    },
  }
</script>