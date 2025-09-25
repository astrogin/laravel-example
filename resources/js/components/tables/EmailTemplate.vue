<template>
  <div>
    <div class="table-responsive">
      <b-table :items="templates" :fields="fields">
        <template slot="name" slot-scope="row">
          <a :href="getEditTemplatePath(row.item.id)">{{ row.item.name }}</a>
        </template>
        <template slot="actions" slot-scope="row">
          <div class="d-inline-block">
            <form class="d-block"
                  :action="getDeleteTemplatePath(row.item.id)"
                  method="post" :id="'delete_' + row.item.id">
              <csrf />
              <input type="hidden" name="_method" value="delete">
              <button type="submit" class="btn btn-danger" :form="'delete_' + row.item.id">
                Delete Template
              </button>
            </form>
          </div>
        </template>
      </b-table>
    </div>
  </div>
</template>
<script>
  import csrf from '../Csrf.vue';

  export default {
    props: {
      templates: {
        required: true
      }
    },
    components: {
      csrf,
    },
    data() {
      return {
        fields: ['id', 'name', 'description', 'actions'],
      }
    },
    methods: {
      getDeleteTemplatePath(id) {
        return this.$store.getters['paths/template/deleteTemplate'](id)
      },
      getEditTemplatePath(id) {
        return this.$store.getters['paths/template/editTemplate'](id)
      }
    }
  }
</script>