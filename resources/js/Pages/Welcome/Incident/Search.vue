<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import BaseButton from '@/Components/BaseButton.vue';
import FormField from '@/Components/FormField.vue';
import FormControl from '@/Components/FormControl.vue';
import {
    mdiArrowRight,
    mdiQrcode
} from "@mdi/js";

const props = defineProps({
    title: { type: String, required: true },
    code: { type: String, required: false, default: null }
});

const form = useForm({ code: props.code })

</script>

<template>
    <Head :title="title" />
    <div>
        <header class="bg-white shadow-sm fixed w-full z-50">
            <div class="container mx-auto px-4 py-3 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <Link href="/" class="flex items-center space-x-3">
                        <img src="/img/logo-sapsam.png" alt="Logo SAPSAM" class="h-10 w-auto">

                        <span class="text-xl font-bold text-[#1A4389]">SAPSAM</span>
                    </Link>
                </div>

                <div class="flex items-center space-x-4">
                    <Link href="/login" class="text-slate-700 hover:text-[#1A4389] font-medium hidden md:block">
                        Iniciar sesión
                    </Link>
                </div>
            </div>
        </header>

        <section class="min-h-screen bg-white pt-20">
            <div class="container mx-auto px-4 py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                
                <div>
                    <h2 class="text-4xl font-bold text-[#1A4389] mb-6">
                        Buscador de incidencias
                    </h2>
                    <p class="text-lg text-slate-600 mb-6">
                        Ingresa el folio de tu reporte para consultar el estado y los detalles de tu incidencia de manera rápida y segura.
                    </p>
                    <Link :href="route('welcome.store.incident')" 
                          class="inline-block px-6 py-3 border-2 border-[#1A4389] text-[#1A4389] rounded-lg font-semibold hover:bg-[#1A4389] hover:text-white transition-colors duration-300">
                        Registrar nueva incidencia
                    </Link>
                </div>

                <div class="bg-white shadow-lg rounded-xl p-8">
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6">Consulta tu folio</h3>
                    <form @submit.prevent="form.get(route('welcome.show.incident', { code: form.code }))">
                        <FormField label="Código de la incidencia:" :error="form.errors.code" help="Ingresa el número de folio que recibiste.">
                            <FormControl 
                                v-model="form.code" 
                                placeholder="Ej: INC-12345678" 
                                :icon="mdiQrcode" 
                            />
                        </FormField>

                        <div class="mt-8">
                            <BaseButton 
                                label="Consultar"
                                type="submit" 
                                color="info" 
                                class="w-full"
                                :icon="mdiArrowRight" 
                                :disabled="form.processing"
                            />
                        </div>
                    </form>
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