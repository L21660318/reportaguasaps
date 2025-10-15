<script setup>
import LayoutMain from "@/Layouts/LayoutMain.vue";
import SectionTitleLineWithButton from "@/Components/SectionTitleLineWithButton.vue";
import { mdiPlus } from "@mdi/js";
import { Link } from "@inertiajs/vue3";

const props = defineProps({ news: Array });
</script>

<template>
  <LayoutMain>
    <SectionTitleLineWithButton :icon="mdiPlus" title="Noticias" main>
      <Link
        :href="route('news.create')"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-md transition duration-300"
      >
        Nueva Noticia
      </Link>
    </SectionTitleLineWithButton>

    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 mt-6">
      <div
        v-for="item in news"
        :key="item.id"
        class="group bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden"
      >
        <div class="relative">
          <img
            :src="item.image"
            alt="Imagen de la noticia"
            class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
          />
          <div
            class="absolute top-3 left-3 px-3 py-1 text-xs font-semibold rounded-full"
            :class="item.is_public ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'"
          >
            {{ item.is_public ? 'Público' : 'Privado' }}
          </div>
        </div>

        <div class="p-5 flex flex-col justify-between h-full">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 group-hover:text-green-700 transition">
              {{ item.title }}
            </h3>
            <p class="text-gray-600 mt-2 text-sm line-clamp-3">
              {{ item.description }}
            </p>
          </div>
          <div class="mt-4 flex justify-end">
            <Link
              :href="route('news.show', item.id)"
              class="text-green-600 hover:text-green-800 font-medium text-sm"
            >
              Leer más →
            </Link>
          </div>
        </div>
      </div>
    </div>
  </LayoutMain>
</template>
