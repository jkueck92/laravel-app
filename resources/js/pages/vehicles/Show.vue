<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm} from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Plus} from 'lucide-vue-next';
import { ref } from 'vue';

interface Vehicle {
    id: number;
    description: string;
    license_plate: string;
    created_at: string;
    updated_at: string;
}

interface Props {
    vehicle: Vehicle;
}

const props = defineProps<Props>();

const form = ref(useForm({
    description: props.vehicle.description,
    licensePlate: props.vehicle.license_plate
}))
const deleteForm = ref(useForm({}));

const deleteVehicle = () => {
    console.log('delete')
}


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
                                        <h1 class="text-2xl font-bold text-gray-900">Fahrzeug bearbeiten</h1>
                                        <p class="text-gray-500 mt-1">Bearbeiten Sie die Details des Fahrzeugs</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form @submit.prevent="form.put(`/vehicles/${props.vehicle.id}`)">
    
                        <section class="p-4 grid gap-y-4">

                            <div class="">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Beschreibung *</label>
                                <input 
                                    type="text"
                                    id="description"
                                    v-model="form.description"
                                    placeholder="z.B. HLF 20-1, TLF 4000, etc."
                                    class="w-full rounded-lg border border-gray-300 bg-white py-3 px-4 text-sm text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
                                    required />
                            </div>
                            <div class="">
                                <label for="license_plate" class="block text-sm font-medium text-gray-700 mb-2">Kennzeichen *</label>
                                <input 
                                    type="text"
                                    id="license_plate" 
                                    v-model="form.licensePlate"
                                    placeholder="z.B. FF-AB 123"
                                    class="w-full rounded-lg border border-gray-300 bg-white py-3 px-4 text-sm text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
                                    required />
                            </div>

                            <div class="">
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


                            <div class="bg-white rounded-lg border border-red-200 p-6">
                                <div class="flex items-start gap-3 mb-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-red-900">Gefahrenbereich</h3>
                                        <p class="text-red-700 text-sm mt-1">
                                            Das Löschen dieses Fahrzeuges ist endgültig und kann nicht rückgängig gemacht werden.
                                        </p>
                                    </div>
                                </div>

                                <button v-if="can('vehicles.manage')"
                                    type="button"
                                    @click="deleteVehicle"
                                    :disabled="deleteForm.processing"
                                    class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <Trash2 class="w-4 h-4" />
                                    {{ deleteForm.processing ? 'Wird gelöscht...' : 'Fahrzeug löschen' }}
                                </button>
                            </div>

                        </section>

                        

                    </form>

                </div>
            </div>
        </div>
    </AppLayout>
</template>