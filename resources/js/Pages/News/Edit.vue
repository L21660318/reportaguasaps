<template>
  <div>
    <h1>Editar Noticia</h1>
    <form @submit.prevent="updateNews" enctype="multipart/form-data">
      <input v-model="form.title" placeholder="Título" required class="form-control mt-2" />
      <textarea v-model="form.description" placeholder="Descripción" required class="form-control mt-2"></textarea>
      <input type="file" @change="handleFile" class="form-control mt-2" />
      <label class="mt-2">
        <input type="checkbox" v-model="form.is_public" /> Publicar
      </label>
      <button type="submit" class="btn btn-success mt-2">Actualizar</button>
    </form>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      form: {
        title: '',
        description: '',
        image: null,
        is_public: false,
      },
    };
  },
  mounted() {
    axios.get(`/api/news/${this.$route.params.id}`).then(res => {
      this.form = res.data;
    });
  },
  methods: {
    handleFile(event) {
      this.form.image = event.target.files[0];
    },
    updateNews() {
      const formData = new FormData();
      formData.append('title', this.form.title);
      formData.append('description', this.form.description);
      formData.append('is_public', this.form.is_public ? 1 : 0);
      if (this.form.image) formData.append('image', this.form.image);

      axios.post(`/api/news/${this.$route.params.id}?_method=PUT`, formData).then(() => {
        this.$router.push('/news');
      });
    },
  },
};
</script>
