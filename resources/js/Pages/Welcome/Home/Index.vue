<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import { Link, usePage } from "@inertiajs/vue3";

const canLogin = ref(true);
const canRegister = ref(true);
const showVideo = ref(false);

const props = usePage().props;
const news = ref(props.news || []);

const currentIndex = ref(0);
let intervalId = null;

// Rotación automática del carrusel
onMounted(() => {
  if (news.value.length > 0) {
    intervalId = setInterval(() => {
      currentIndex.value = (currentIndex.value + 1) % news.value.length;
    }, 5000);
  }
});

onUnmounted(() => {
  clearInterval(intervalId);
});

const newsContainer = ref(null);

const scrollLeft = () => {
  if (newsContainer.value) {
    newsContainer.value.scrollBy({ left: -300, behavior: "smooth" });
  }
};

const scrollRight = () => {
  if (newsContainer.value) {
    newsContainer.value.scrollBy({ left: 300, behavior: "smooth" });
  }
};
</script>

<template>
  <div>
    <!-- Header -->
    <header class="bg-white shadow-sm fixed w-full z-50">
      <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-2">
          <Link href="/" class="flex items-center space-x-3">
            <img src="/img/logo-sapsam.png" alt="Logo SAPSAM" class="h-10 w-auto" />
            <span class="text-xl font-bold text-[#1A4389]">SAPSAM</span>
          </Link>
        </div>

        <div class="flex items-center space-x-4">
          <Link
            v-if="canLogin"
            href="/login"
            class="text-slate-700 hover:text-[#1A4389] font-medium hidden md:block"
            >Iniciar sesión</Link
          >
          <button class="md:hidden text-slate-700">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
          </button>
        </div>
      </div>
    </header>

    <!-- Sección principal -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <!-- Columna Izquierda -->
        <div class="text-center md:text-left">
          <h2 class="text-4xl font-bold text-[#1A4389] mb-6">Reporte de Incidencias Sapsam</h2>
          <p class="text-lg text-slate-600 mb-6">
            Registra y gestiona incidencias relacionadas con el suministro de agua potable, drenaje y
            alcantarillado en Matehuala.
          </p>
          <button
            @click="showVideo = true"
            class="inline-block px-6 py-3 border-2 border-[#1A4389] text-[#1A4389] rounded-lg font-semibold hover:bg-[#1A4389] hover:text-white transition-colors duration-300"
          >
            Conoce más de Sapsam
          </button>
        </div>

        <!-- Columna Derecha (Botones) -->
        <div class="flex flex-col space-y-4 w-full">
          <!-- Inicio -->
          <div class="flex items-center w-full">
            <span class="w-1 h-12 bg-[#e63946] mr-3"></span>
            <Link
              href="/"
              class="relative flex-1 block p-4 text-lg font-bold text-center rounded-lg border-2 overflow-hidden group"
              style="border-color: #e63946; color: #e63946"
            >
              <span class="relative z-10 group-hover:text-white transition-colors duration-300">
                Inicio
              </span>
              <span
                class="absolute inset-0 bg-[#e63946] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"
              ></span>
            </Link>
          </div>

          <!-- Incidencias -->
          <div class="flex items-center w-full">
            <span class="w-1 h-12 bg-[#007f91] mr-3"></span>
            <Link
              href="/welcome/incident/create"
              class="relative flex-1 block p-4 text-lg font-bold text-center rounded-lg border-2 overflow-hidden group"
              style="border-color: #007f91; color: #007f91"
            >
              <span class="relative z-10 group-hover:text-white transition-colors duration-300">
                Incidencias
              </span>
              <span
                class="absolute inset-0 bg-[#007f91] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"
              ></span>
            </Link>
          </div>

          <!-- Buscar Incidencias -->
          <div class="flex items-center w-full">
            <span class="w-1 h-12 bg-[#2a9d8f] mr-3"></span>
            <Link
              href="/welcome/incident/search"
              class="relative flex-1 block p-4 text-lg font-bold text-center rounded-lg border-2 overflow-hidden group"
              style="border-color: #2a9d8f; color: #2a9d8f"
            >
              <span class="relative z-10 group-hover:text-white transition-colors duration-300">
                Buscar Incidencias
              </span>
              <span
                class="absolute inset-0 bg-[#2a9d8f] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"
              ></span>
            </Link>
          </div>

          <!-- Tipo de Incidentes -->
          <div class="flex items-center w-full">
            <span class="w-1 h-12 bg-[#f4a261] mr-3"></span>
            <Link
              href="#"
              class="relative flex-1 block p-4 text-lg font-bold text-center rounded-lg border-2 overflow-hidden group"
              style="border-color: #f4a261; color: #f4a261"
            >
              <span class="relative z-10 group-hover:text-white transition-colors duration-300">
                Tipo de Incidentes
              </span>
              <span
                class="absolute inset-0 bg-[#f4a261] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"
              ></span>
            </Link>
          </div>

          <!-- Acerca de -->
          <div class="flex items-center w-full">
            <span class="w-1 h-12 bg-[#e76f51] mr-3"></span>
            <Link
              href="/formacion"
              class="relative flex-1 block p-4 text-lg font-bold text-center rounded-lg border-2 overflow-hidden group"
              style="border-color: #e76f51; color: #e76f51"
            >
              <span class="relative z-10 group-hover:text-white transition-colors duration-300">
                Acerca de
              </span>
              <span
                class="absolute inset-0 bg-[#e76f51] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"
              ></span>
            </Link>
          </div>
        </div>
      </div>

      <!-- Modal con Video -->
      <div
        v-if="showVideo"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      >
        <div class="bg-white rounded-2xl shadow-lg w-11/12 md:w-2/3 lg:w-1/2 relative">
          <!-- Botón Cerrar -->
          <button
            @click="showVideo = false"
            class="absolute top-3 right-3 text-gray-700 hover:text-red-600 text-2xl"
          >
            ✕
          </button>

          <!-- Contenedor del Video -->
          <div class="p-5">
            <video controls autoplay class="w-full rounded-lg">
              <source src="/videos/sapsam.mp4" type="video/mp4" />
              Tu navegador no soporta la reproducción de videos.
            </video>
          </div>
        </div>
      </div>
    </section>

        <!-- Carrusel de Noticias -->
      <section class="relative w-full bg-white py-6">
      <div class="container mx-auto px-4 relative">
        <!-- Flecha izquierda -->
        <button
          @click="scrollLeft"
          class="absolute left-0 top-1/2 transform -translate-y-1/2 z-10 bg-white rounded-full shadow p-2 hover:bg-gray-100"
        >
          ◀
        </button>

        <!-- Contenedor horizontal -->
        <div
          ref="newsContainer"
          class="overflow-x-auto flex gap-4 snap-x snap-mandatory scrollbar-hide"
        >
          <div
            v-for="(item, index) in news"
            :key="index"
            class="flex-none w-80 md:w-1/2 bg-white rounded-xl shadow-md snap-center"
          >
            <img
              :src="item.image || '/img/default.jpg'"
              alt="Noticia"
              class="w-full h-40 md:h-48 object-cover rounded-t-xl"
            />
            <div class="p-4">
              <h2 class="text-lg md:text-xl font-bold text-[#1A4389]">
                {{ item.title }}
              </h2>
              <p class="text-sm text-slate-700 mt-1">
                {{ item.description }}
              </p>
            </div>
          </div>
        </div>

        <!-- Flecha derecha -->
        <button
          @click="scrollRight"
          class="absolute right-0 top-1/2 transform -translate-y-1/2 z-10 bg-white rounded-full shadow p-2 hover:bg-gray-100"
        >
          ▶
        </button>
      </div>
    </section>




    <!-- Servicios -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-[#1A4389] mb-12">
          Tipos de Incidentes que Gestionamos
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div
            class="bg-[#C1DA2C]/10 p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow"
          >
            <div
              class="w-14 h-14 bg-[#C1DA2C]/20 rounded-lg flex items-center justify-center mb-4"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-8 w-8 text-[#1A4389]"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-[#1A4389] mb-2">Fugas de Agua</h3>
            <p class="text-slate-700">
              Reporte y seguimiento de fugas en la red de distribución de agua potable.
            </p>
          </div>

          <div
            class="bg-[#C1DA2C]/10 p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow"
          >
            <div
              class="w-14 h-14 bg-[#C1DA2C]/20 rounded-lg flex items-center justify-center mb-4"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-8 w-8 text-[#1A4389]"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-[#1A4389] mb-2">Obstrucción de Drenajes</h3>
            <p class="text-slate-700">
              Atención a reportes de colapsos y obstrucciones en el sistema de drenaje.
            </p>
          </div>

          <div
            class="bg-[#C1DA2C]/10 p-6 rounded-xl shadow-sm hover:shadow-md transition-shadow"
          >
            <div
              class="w-14 h-14 bg-[#C1DA2C]/20 rounded-lg flex items-center justify-center mb-4"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-8 w-8 text-[#1A4389]"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-[#1A4389] mb-2">Solicitudes de Pipas</h3>
            <p class="text-slate-700">
              Gestión de solicitudes de suministro de agua mediante pipas en casos de emergencia.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#1A4389] text-white py-12">
      <div class="container mx-auto px-4 text-center">
        <p>© 2023 Comisión del Agua del Estado de México. Todos los derechos reservados.</p>
      </div>
    </footer>
  </div>
</template>

<style scoped>
body {
  font-family: "Inter", sans-serif;
}
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.water-wave {
  background: linear-gradient(180deg, #c1da2c 0%, #1a4389 100%);
  position: relative;
  overflow: hidden;
}

.water-wave::after {
  content: "";
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 20%;
  background-size: cover;
  background-position: center;
  z-index: 10;
}

.btn-primary {
  background: linear-gradient(90deg, #c1da2c 0%, #1a4389 100%);
  transition: all 0.3s ease;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(28, 72, 137, 0.4);
}

.btn-secondary {
  background: white;
  color: #1a4389;
  transition: all 0.3s ease;
}

.btn-secondary:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
}
</style>
