<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3'
import { mdiAccount, mdiAsterisk } from '@mdi/js'
import CardBox from '@/Components/CardBox.vue'
import FormCheckRadioGroup from '@/Components/FormCheckRadioGroup.vue'
import FormField from '@/Components/FormField.vue'
import FormControl from '@/Components/FormControl.vue'
import BaseButton from '@/Components/BaseButton.vue'
import BaseButtons from '@/Components/BaseButtons.vue'
import FormValidationErrors from '@/Components/FormValidationErrors.vue'
import NotificationBarInCard from '@/Components/NotificationBarInCard.vue'

const props = defineProps({
    canResetPassword: Boolean,
    status: {
        type: String,
        default: null
    }
})

const form = useForm({
    email: '',
    password: '',
    remember: []
})

const submit = () => {
    form
        .transform(data => ({
            ...data,
            remember: form.remember && form.remember.length ? 'on' : ''
        }))
        .post(route('login.store'), {
            onFinish: () => form.reset('password'),
        })
}
</script>

<template>
    <Head title="Iniciar sesión" />
    <div>
        <header class="bg-white shadow-sm fixed w-full z-50">
            <div class="container mx-auto px-4 py-3 flex justify-between items-center">
                <Link href="/" class="flex items-center space-x-3">
                    <img src="/img/logo-sapsam.png" alt="Logo SAPSAM" class="h-10 w-auto">
                    <span class="text-xl font-bold text-[#1A4389]">SAPSAM</span>
                </Link>
                <div class="flex items-center space-x-4">
                    <Link href="/" class="text-slate-700 hover:text-[#1A4389] font-medium hidden md:block">
                        Volver al inicio
                    </Link>
                </div>
                <div class="flex items-center space-x-4">
                    <Link href="/" class="text-slate-700 hover:text-[#1A4389] font-medium hidden md:block">
                        Volver al inicio
                    </Link>
                </div>
            </div>
        </header>

        <main class="min-h-screen flex items-center justify-center bg-slate-50 pt-16">
            <div class="w-full max-w-4xl mx-4 my-8 flex rounded-2xl shadow-2xl overflow-hidden">
                
                <div class="w-full lg:w-3/5 bg-white">
                    <CardBox is-form @submit.prevent="submit" class="p-8 sm:p-12 h-full">
                        <h1 class="my-4 text-center text-3xl font-bold text-[#1A4389]">
                            Bienvenido
                        </h1>

                        <FormValidationErrors class="mb-4" />

                        <NotificationBarInCard v-if="status" color="info" class="mb-4">
                            {{ status }}
                        </NotificationBarInCard>

                        <FormField label="Correo electrónico:" required help="Por favor, introduce tu email.">
                            <FormControl v-model="form.email" :icon="mdiAccount" type="email"
                                placeholder="tucorreo@ejemplo.com" required />
                        </FormField>

                        <FormField label="Contraseña:" required help="Por favor, introduce tu contraseña.">
                            <FormControl v-model="form.password" :icon="mdiAsterisk" type="password"
                                placeholder="Contraseña" required />
                        </FormField>

                        <div class="flex flex-wrap items-center justify-between mb-6">
                            <FormCheckRadioGroup v-model="form.remember" name="remember"
                                :options="{ remember: 'Recordar' }" />
                            <Link v-if="canResetPassword" :href="route('password.request')"
                                class="text-sm text-blue-600 hover:text-blue-800">
                                ¿Olvidaste tu contraseña?
                            </Link>
                        </div>

                        <BaseButtons>
                            <BaseButton class="w-full py-3" type="submit" color="info" label="Iniciar sesión"
                                :class="{ 'opacity-25': form.processing }" :disabled="form.processing" />
                        </BaseButtons>
                    </CardBox>
                </div>

                <div class="hidden lg:flex lg:w-2/5 bg-[url('/img/login-image.jpg')] bg-cover bg-center text-white p-8 items-center">
                    <div class="bg-black/60 p-8 rounded-lg text-center">
                         <h2 class="font-bold text-3xl mb-4">Acceso Restringido</h2>
                         <p class="text-slate-300">Este es el portal de administración de SAPSAM. Por favor, ingrese sus credenciales para continuar.</p>
                    </div>
                </div>

            </div>
        </main>

        <footer class="bg-[#1A4389] text-white py-12">
            <div class="container mx-auto px-4 text-center">
                <p>© 2025 Comisión Nacional del Agua. Todos los derechos reservados.</p>
            </div>
        </footer>
    </div>
</template>