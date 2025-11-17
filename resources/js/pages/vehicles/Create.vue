<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm} from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Plus} from 'lucide-vue-next';
import { ref } from 'vue';

const form = ref(useForm({
    description: '',
    licensePlate: ''
}))

</script>
<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-1">
            
            <div class="flex justify-center">
                <div class="w-full max-w-7xl">

                    <div class="p-4">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <div>
                                        <h1 class="text-2xl font-bold text-gray-900">Neues Fahrzeug erfassen</h1>
                                        <p class="text-gray-500 mt-1">Erfassen Sie ein neues Fahrzeug im System</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form @submit.prevent="form.post(`/vehicles`)">

                        <div class="grid">
                            <div class="space-y-3">
    
                                <section class="p-4">
                                    <div class="flex mb-6">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">Fahrzeuginformationen</h3>
                                            <p class="text-sm text-gray-500">Geben Sie die grundlegenden Fahrzeugdaten ein</p>
                                        </div>
                                    </div>
            
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Beschreibung *</label>
                                            <input 
                                                type="text"
                                                id="description"
                                                v-model="form.description"
                                                placeholder="z.B. HLF 20-1, TLF 4000, etc."
                                                class="w-full rounded-lg border border-gray-300 bg-white py-3 px-4 text-sm text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
                                                required />
                                        </div>
                                        <div>
                                            <label for="license_plate" class="block text-sm font-medium text-gray-700 mb-2">Kennzeichen *</label>
                                            <input 
                                                type="text"
                                                id="license_plate" 
                                                v-model="form.licensePlate"
                                                placeholder="z.B. FF-AB 123"
                                                class="w-full rounded-lg border border-gray-300 bg-white py-3 px-4 text-sm text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
                                                required />
                                        </div>
                                    </div>
                                </section>

                                <div class="px-4">
                                    <button 
                                        type="submit"
                                        :disabled="form.processing"
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        {{ form.processing ? 'Wird gespeichert...' : 'Fahrzeug speichern' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </AppLayout>
</template>