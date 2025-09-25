<template>
  <div class="text-center">
    <form :action="$store.state.paths.student.routes.families.store" method="post">
      <csrf />
      <div class="form-group">
        <label for="name"><h3>Family Name</h3></label>
        <input type="text" class="form-control" :class="{'border-danger': errors['family.name']}" name="family[name]"
               id="name" placeholder="Family Name" v-model="data.name">
        <small v-if="errors['family.name']" class="form-text text-danger">
          <p class="mb-0 float-left" v-for="error in errors['family.name']">
            {{ error }}
          </p>
        </small>
      </div>
      <div class="mt-4">
        <h3>Add Students to Family</h3>
        <add-students :classifications="classifications"
                      :studioStudents="students"
                      :students="data.students"
                      inputName="family[students]"
                      errorName="family.students" />
      </div>
      <button class="btn btn-success mt-5">Submit</button>
    </form>
  </div>
</template>
<script>
  import AddStudents from '../student/AddStudents.vue';
  import csrf from '../../Csrf.vue';
  import {mapGetters, mapActions} from 'vuex';

  export default {
    props: {
      students: {
        required: true,
      },
      classifications: {
        required: true,
      },
    },
    data() {
      return {
        data: {}
      }
    },
    created() {
      this.data = this.$store.getters['input/old']('family', {});
    },
    components: {
      csrf,
      AddStudents,
    },
    computed: {
      ...mapGetters({
        errors: 'error/getErrors',
      }),
    },
  }
</script>