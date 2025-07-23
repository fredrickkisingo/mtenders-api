<template>
  <div class="container">
    <page-title :title="`Signature Details: ${signature.title}`">
      <template slot="button">
        <a href="#" @click.prevent="destroy" class="btn btn-danger float-right">
          <i class="lni-trash mr-2"></i> Delete
        </a>
      </template>
      <template slot="button">
        <router-link
          :to="{ name: 'signatures.edit', params: { id: signature.id } }"
          class="btn btn-warning mr-2 float-right"
        >
          <i class="lni-pencil mr-2"></i> Edit
        </router-link>
      </template>
    </page-title>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <p>
                  <strong>Title:</strong>
                  <span>{{ signature.title }}</span>
                </p>
                <p>
                  <strong>Type:</strong>
                  <span>{{ signature.type === 'signature1' ? 'Signature 1' : 'Signature 2' }}</span>
                </p>
                <p>
                  <strong>Created:</strong>
                  <span>{{ formatDate(signature.created_at) }}</span>
                </p>
                <p>
                  <strong>Last Updated:</strong>
                  <span>{{ formatDate(signature.updated_at) }}</span>
                </p>
              </div>
              <div class="col-md-6 text-center">
                <p><strong>Signature Image:</strong></p>
                <img
                  v-if="signature.file_url"
                  :src="signature.file_url"
                  alt="Signature"
                  class="img-fluid"
                  style="max-height: 200px; border: 1px solid #ddd; padding: 10px;"
                />
                <p v-else class="text-muted">No signature image available</p>
              </div>
            </div>
            <hr />
            <div class="row">
              <div class="col-md-12">
                <router-link
                  :to="{ name: 'signatures.index' }"
                  class="btn btn-secondary"
                >
                  <i class="lni-arrow-left mr-2"></i> Back to Signatures
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  mounted() {
    this.fetch();
  },

  data() {
    return {
      signature: {
        id: null,
        title: "",
        type: "",
        path: "",
        file_url: "",
        created_at: null,
        updated_at: null
      }
    };
  },

  methods: {
    fetch() {
      this.$loader.start();
      this.$axios
        .get(`/api/v1/dashboard/signatures/${this.$route.params.id}`)
        .then((response) => {
          this.signature = response.data;
          this.$loader.stop();
        })
        .catch((error) => {
          this.$http(error.response);
          this.$loader.stop();
        });
    },

    destroy() {
      if (confirm("Are you sure you want to delete this signature?")) {
        this.$loader.start();
        this.$axios
          .delete(`/api/v1/dashboard/signatures/${this.signature.id}`)
          .then(() => {
            this.$router.push({ name: 'signatures.index' });
          })
          .catch(error => {
            this.$http.serverError(error.response);
            this.$loader.stop();
          });
      }
    },

    formatDate(dateString) {
      if (!dateString) return 'N/A';

      const date = new Date(dateString);
      return date.toLocaleString();
    }
  }
};
</script>
