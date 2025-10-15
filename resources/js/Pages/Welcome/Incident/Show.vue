<script setup>
import { Head, Link } from '@inertiajs/vue3';
import FormField from '@/Components/FormField.vue';
import {
    mdiInformation
} from "@mdi/js";
import LabelControl from '@/Components/LabelControl.vue';
import NotFound from './Partials/NotFound.vue';
import IncidentInfo from "@/Components/Incident.vue";
import Working from './Partials/Working.vue';
import NotificationBar from '@/Components/NotificationBar.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination, Scrollbar, A11y } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/scrollbar';

const props = defineProps({
    title: { type: String, required: true },
    incident: { type: Object, required: false, default: null }
});

</script>

<template>
    <Head :title="title" />
    <div>
        <header class="bg-white shadow-sm fixed w-full z-50">
            <div class="container mx-auto px-4 py-3 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-[#1A4389] rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-[#1A4389]">SAPSAM</span>
                </div>
                <div class="flex items-center space-x-4">
                    <Link href="/login" class="text-slate-700 hover:text-[#1A4389] font-medium hidden md:block">
                        Iniciar sesión
                    </Link>
                </div>
            </div>
        </header>

        <section class="min-h-screen bg-slate-50 pt-20">
            <div class="container mx-auto py-12 px-4">
                
                <NotificationBar v-if="$page.props.flash.success" color="success" :icon="mdiInformation" :outline="false" class="mb-6">
                    {{ $page.props.flash.success }}
                </NotificationBar>

                <div class="max-w-4xl mx-auto text-center mb-10">
                    <h2 class="text-4xl text-[#1A4389] font-extrabold md:text-5xl">
                        Detalles de la Incidencia
                    </h2>
                    <p class="text-slate-600 text-base md:text-lg mt-3">
                        A continuación se muestra el estado actual y la información relacionada con tu reporte.
                    </p>
                </div>
                
                <div v-if="incident" class="bg-white shadow-lg rounded-xl overflow-hidden">
                    <div class="md:grid md:grid-cols-5">
                        <div class="col-span-3 p-6 md:p-8 md:border-r border-slate-200">
                            <IncidentInfo :incident="incident" />
                        </div>
                        
                        <div class="col-span-2 p-6 md:p-8 bg-slate-50/70">
                            <div class="sticky top-20">
                                <h3 class="font-semibold text-xl text-slate-800 mb-5">Evidencia Capturada</h3>
                                <div v-if="incident.evidence">
                                    <FormField label="Comentarios del técnico:">
                                        <p class="text-slate-600 text-sm p-3 bg-white rounded-md border border-slate-200 min-h-[100px]">
                                            {{ incident.evidence.comments ?? 'Sin comentarios adicionales.' }}
                                        </p>
                                    </FormField>
                                    
                                    <swiper v-if="incident.evidence.files.length > 0"
                                        :modules="[Navigation, Pagination, Scrollbar, A11y]" 
                                        :slides-per-view="1"
                                        :space-between="50" 
                                        navigation 
                                        :pagination="{ clickable: true }"
                                        class="mt-4"
                                    >
                                        <swiper-slide v-for="file in incident.evidence.files" :key="file.id">
                                            <img :src="'/storage/' + file.path" alt="Evidencia fotográfica" class="rounded-lg w-full object-cover h-64">
                                        </swiper-slide>
                                    </swiper>
                                    <p v-else class="text-center text-sm text-slate-500 mt-4">No hay archivos de evidencia.</p>
                                </div>
                                <Working v-else />
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="bg-white shadow-lg rounded-xl p-6 md:p-8 mt-10">
                    <div class="flex flex-col items-center py-10">
                        <NotFound label="Realizar otra consulta" route-name="welcome.search.incident" />
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-[#1A4389] text-white py-12">
            <div class="container mx-auto px-4 text-center">
                <p>© 2025 Comisión Nacional del Agua. Todos los derechos reservados.</p>
            </div>
        </footer>
    </div>
</template>