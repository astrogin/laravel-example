<template>
  <div>
    <div>
      <a class="btn btn-primary" :href="$store.state.paths.student.routes.families.create">Create Family</a>
    </div>
    <b-table hover :items="families" :fields="fields">
      <template slot="name" slot-scope="row">
        <a :href="getUserEditStudentFamilyPath(row.item.id)">{{ row.value }}</a>
      </template>
      <template slot="actions" slot-scope="row">
        <form :action="getUserDeleteStudentFamilyPath(row.item.id)" method="post">
          <csrf />
          <input type="hidden" name="_method" value="delete">
          <button class="btn btn-outline-danger">Delete</button>
        </form>
      </template>
    </b-table>
  </div>
</template>
<script>
  import csrf from '../../Csrf.vue';
  import {mapGetters} from 'vuex';

  export default {
    props: {
      families: {
        required: true,
      }
    },
    components: {
      csrf
    },
    data() {
      return {
        fields: {
          id: {
            label: 'ID'
          },
          name: {
            label: 'Name'
          },
          actions: {
            label: 'Actions',
            class: 'text-center'
          }
        },
      }
    },
    methods: {
      getUserDeleteStudentFamilyPath(id) {
        return this.$store.getters['paths/student/userDeleteStudentFamily'](id);
      },
      getUserEditStudentFamilyPath(id) {
        return this.$store.getters['paths/student/userEditStudentFamily'](id);
      },
    }
  }
</script>