<script setup>
defineProps({ form: Object });
</script>

<template>
  <div class="space-y-6 text-gray-800">
    <div>
      <label class="block text-sm font-semibold text-gray-600 mb-1">Título</label>
      <input
        v-model="form.title"
        type="text"
        placeholder="Ingresa el título de la noticia"
        class="w-full border border-gray-300 rounded-xl p-2.5 bg-gray-100 text-gray-900 placeholder-gray-500 
               focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
      />
      <span v-if="form.errors.title" class="text-red-600 text-sm">{{ form.errors.title }}</span>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-600 mb-1">Descripción</label>
      <textarea
        v-model="form.description"
        rows="4"
        placeholder="Agrega una breve descripción..."
        class="w-full border border-gray-300 rounded-xl p-2.5 bg-gray-100 text-gray-900 placeholder-gray-500 
               focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
      ></textarea>
      <span v-if="form.errors.description" class="text-red-600 text-sm">{{ form.errors.description }}</span>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-600 mb-1">Imagen (URL o ruta)</label>
      <input
        v-model="form.image"
        type="text"
        placeholder="https://ejemplo.com/imagen.jpg"
        class="w-full border border-gray-300 rounded-xl p-2.5 bg-gray-100 text-gray-900 placeholder-gray-500 
               focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
      />
      <span v-if="form.errors.image" class="text-red-600 text-sm">{{ form.errors.image }}</span>
    </div>

    <div class="flex items-center space-x-2 mt-4">
      <input
        v-model="form.is_public"
        type="checkbox"
        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-400"
      />
      <label class="text-gray-700 text-sm font-medium">¿Publicar noticia?</label>
    </div>
  </div>
</template>
