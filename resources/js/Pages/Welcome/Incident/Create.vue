<script setup>
import { ref, provide } from "vue";
import { Link, useForm } from "@inertiajs/vue3";
import Swal from "sweetalert2";
import "sweetalert2/dist/sweetalert2.min.css";

import FormField from "@/Components/FormField.vue";
import FormControl from "@/Components/FormControl.vue";
import BaseButton from "@/Components/BaseButton.vue";
import BaseDivider from "@/Components/BaseDivider.vue";
import CardBoxComponentEmpty from "@/Components/CardBoxComponentEmpty.vue";
import LocationForm from "@/Components/LocationForm.vue";
import { Tabs, Tab } from "flowbite-vue";
import { mdiTrashCan, mdiContentSave } from "@mdi/js";

const props = defineProps({
  title: { type: String, required: true },
  routeName: { type: String, required: true },
  incidentTypes: { type: Object, required: true, default: {} },
});

const showVideo = ref(false);
const activeTab = ref("general");
const isLoading = ref(false);

const form = useForm({
  description: null,
  report_id: null,
  location_id: null,
  incident_type_id: null,
  incident_status_id: null,
  files: [],
  names: null,
  first_surname: null,
  second_surname: null,
  number: null,
  contact_email: null,
  street: null,
  interior_number: null,
  exterior_number: null,
  additional: null,
  references: null,
  neighborhood_id: null,
  city_id: null,
  state_id: null,
});

// Guardar formulario
const saveForm = () => {
  if (!props.routeName || props.routeName.trim() === "") {
    Swal.fire({
      title: "Error de configuración",
      text: "La ruta no está definida correctamente.",
      icon: "error",
      confirmButtonText: "Ok",
    });
    return;
  }

  isLoading.value = true;

  form.post(route(props.routeName), {
    forceFormData: true, // Importante para enviar archivos
    onSuccess: () => {
      isLoading.value = false;
      Swal.fire({
        title: "¡Éxito!",
        text: "Tu incidencia ha sido registrada correctamente.",
        icon: "success",
        confirmButtonText: "Ok",
      });
      form.reset();
    },
    onError: () => {
      isLoading.value = false;
      Swal.fire({
        title: "UPS!",
        text: "Al parecer hay campos inválidos, por favor revísalos.",
        icon: "info",
        confirmButtonText: "Ok",
      });

      // --- MEJORA: Navegación automática a la pestaña con error ---
      const firstErrorKey = Object.keys(form.errors)[0];
      if (!firstErrorKey) return;

      const fieldToTabMap = {
        incident_type_id: 'general',
        description: 'general',
        names: 'general',
        first_surname: 'general',
        second_surname: 'general',
        number: 'general',
        contact_email: 'general',
        street: 'location',
        exterior_number: 'location',
        neighborhood_id: 'location',
        city_id: 'location',
        state_id: 'location',
        files: 'images',
      };
      
      const errorTab = fieldToTabMap[firstErrorKey];
      if (errorTab) {
        activeTab.value = errorTab;
      }
      // --- FIN DE LA MEJORA ---
    },
  });
};

// Manejo de archivos
const handleFileInput = (event) => {
  const newFiles = Array.from(event.target.files);
  if (form.files.length + newFiles.length > 5) {
    Swal.fire({
      title: "Límite de imágenes superado",
      text: "Máximo 5 imágenes",
      icon: "info",
      confirmButtonText: "Ok!",
    });
    return;
  }
  form.files.push(...newFiles);
};

const getImage = (index) => URL.createObjectURL(form.files[index]);

const removeFile = (index) => {
  form.files.splice(index, 1);
  form.errors[`files.${index}`] = null;
};

provide("form", form);
</script>

<template>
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

    <section class="py-20 bg-white pt-16">
      <div class="container mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div>
          <h2 class="text-4xl font-bold text-[#1A4389] mb-6">{{ title }}</h2>
          <p class="text-lg text-slate-600 mb-6">
            La Comisión Nacional del Agua ha creado este espacio para que puedas reportar incidencias en tu comunidad.
          </p>
          <button @click="showVideo = true"
            class="inline-block px-6 py-3 border-2 border-[#1A4389] text-[#1A4389] rounded-lg font-semibold hover:bg-[#1A4389] hover:text-white transition-colors duration-300">
            Conoce más de Sapsam
          </button>
        </div>

        <div class="bg-white shadow-lg rounded-xl p-6">
          <Tabs v-model="activeTab" variant="pills">
            <Tab name="general" title="Datos generales">
              <FormField label="Tipo de incidencia:" required :error="form.errors.incident_type_id">
                <FormControl v-model="form.incident_type_id" :options="incidentTypes" />
              </FormField>

              <FormField label="Descripción:" required :error="form.errors.description">
                <FormControl type="textarea" height="h-36" v-model="form.description" placeholder="Describe la incidencia" />
              </FormField>

              <div class="grid grid-cols-1 gap-2 md:grid-cols-2 lg:grid-cols-3">
                <FormField label="Nombre(s):" required :error="form.errors.names">
                  <FormControl v-model="form.names" placeholder="Ingresa tu nombre" />
                </FormField>
                <FormField label="Apellido paterno:" :error="form.errors.first_surname">
                  <FormControl v-model="form.first_surname" placeholder="Apellido paterno" />
                </FormField>
                <FormField label="Apellido materno:" :error="form.errors.second_surname">
                  <FormControl v-model="form.second_surname" placeholder="Apellido materno" />
                </FormField>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <FormField label="Teléfono:" required :error="form.errors.number">
                  <FormControl v-model="form.number" placeholder="Teléfono de contacto" />
                </FormField>
                <FormField label="Correo electrónico:" required :error="form.errors.contact_email">
                  <FormControl v-model="form.contact_email" placeholder="Correo electrónico" />
                </FormField>
              </div>
            </Tab>

            <Tab name="location" title="Ubicación">
              <LocationForm />
            </Tab>

            <Tab name="images" title="Cargar imágenes">
              <label class="mb-4 inline-block cursor-pointer w-32 p-2 bg-blue-700 text-white rounded text-center">
                Subir imágenes
                <input
                  id="file-upload"
                  class="hidden"
                  accept=".jpg,.jpeg,.png"
                  multiple
                  name="files[]" 
                  @input="handleFileInput"
                  type="file"
                />
              </label>

              <FormField label="Imágenes seleccionadas" required :error="form.errors.files">
                 <div v-if="form.files.length" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                  <div v-for="(file, index) in form.files" :key="index" class="relative group aspect-square">
                    <img :src="getImage(index)" class="w-full h-full object-cover rounded-lg shadow-md" />
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 rounded-lg flex items-center justify-center">
                      <BaseButton 
                        :icon="mdiTrashCan" 
                        color="danger" 
                        small 
                        class="opacity-0 group-hover:opacity-100"
                        @click="removeFile(index)" 
                      />
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-60 text-white text-xs p-1 rounded-b-lg truncate">
                      <p class="truncate">{{ file.name }}</p>
                      <p>{{ (file.size / 1000).toFixed(2) }} KB</p>
                    </div>
                  </div>
                </div>
                <CardBoxComponentEmpty v-else />
              </FormField>
            </Tab>
          </Tabs>

          <BaseDivider />
          <BaseButton
            :processing="form.processing"
            @click="saveForm"
            :icon="mdiContentSave"
            type="button"
            color="success"
            label="Guardar"
          />
        </div>
      </div>
    </section>

    <div v-if="showVideo" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl shadow-lg w-11/12 md:w-2/3 lg:w-1/2 relative">
        <button @click="showVideo = false"
          class="absolute top-3 right-3 text-gray-700 hover:text-red-600 text-2xl">
          ✕
        </button>
        <div class="p-5">
          <video controls autoplay class="w-full rounded-lg">
            <source src="/videos/sapsam.mp4" type="video/mp4" />
            Tu navegador no soporta la reproducción de videos.
          </video>
        </div>
      </div>
    </div>

    <footer class="bg-[#1A4389] text-white py-12">
      <div class="container mx-auto px-4 text-center">
        <p>© 2025 Comisión Nacional del Agua. Todos los derechos reservados.</p>
      </div>
    </footer>
  </div>
</template>