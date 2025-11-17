<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm} from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Plus, LayoutDashboard} from 'lucide-vue-next';
import { ref, reactive } from 'vue';

interface Props {
    vehicles: array,
    breathingApparatuses: array
}

const props = defineProps<Props>();

const form = ref(useForm({
    breathingApparatusId: null,
    vehicleId: null,
    usedMaskIdentifier: null,
    newMaskIdentifier: null,
    usedRegulatorIdentifier: null,
    newRegulatorIdentifier: null,
    usedCylinderIdentifier: null,
    check: {
        fillPressure: null,
        pressureTestPassed: null,
        warningDeviceOk: null,
        warningPressure: null
    }
}))

interface PressureTestTimer {
  active: boolean;
  seconds: number;
  interval: null;
}

const pressureTestTimer = reactive<PressureTestTimer>({
      active: false,
      seconds: 60,
      interval: null
    });

const startPressureTestTimer = () => {
    pressureTestTimer.active = true;
    pressureTestTimer.seconds = 60;
    
    pressureTestTimer.interval = setInterval(() => {
      pressureTestTimer.seconds--;
      
      if (pressureTestTimer.seconds <= 0) {
        clearInterval(pressureTestTimer.interval);
        pressureTestTimer.active = false;
        // Optional: Sound oder Notification abspielen
      }
    }, 1000);
  };
  
const stopPressureTestTimer = () => {
    if (pressureTestTimer.interval) {
      clearInterval(pressureTestTimer.interval);
      pressureTestTimer.active = false;
    }
  };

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
                                        <h1 class="text-2xl font-bold text-gray-900">Neuen Wechsel erfassen</h1>
                                        <p class="text-gray-500 mt-1">Erfassen Sie den Wechsel von Atemschutz-Komponenten</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form @submit.prevent="form.post(`/changes`)">

                        <div class="grid">
                            <div class="space-y-3">
    
                                <section class="p-4">
                                    <div class="flex mb-6">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">Geräteinformationen</h3>
                                            <p class="text-sm text-gray-500">Wählen Sie Gerät und Fahrzeug aus</p>
                                        </div>
                                    </div>
            
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="breathing_apparatus" class="block text-sm font-medium text-gray-700 mb-2">Atemschutzgerät *</label>
                                            <select 
                                                id="breathing_apparatus"
                                                v-model="form.breathingApparatusId"
                                                class="w-full rounded-lg border border-gray-300 bg-white py-3 px-4 text-sm text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
                                                required>
                                                <option value="">Gerät auswählen</option>
                                                <option v-for="breathingApparatuse in breathingApparatuses" :key="breathingApparatuse.id" :value="breathingApparatuse.id">
                                                    {{ breathingApparatuse.identifier }}
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="vehicle" class="block text-sm font-medium text-gray-700 mb-2">Fahrzeug *</label>
                                            <select 
                                                id="vehicle" 
                                                v-model="form.vehicleId"
                                                class="w-full rounded-lg border border-gray-300 bg-white py-3 px-4 text-sm text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors"
                                                required>
                                                <option value="">Fahrzeug auswählen</option>
                                                <option v-for="vehicle in vehicles" :key="vehicle.id" :value="vehicle.id">
                                                    {{ vehicle.license_plate }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </section>

                                <section class="p-4">
                                    <div class="flex items-center gap-3 mb-6">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">Komponentenwechsel</h3>
                                            <p class="text-sm text-gray-500">Erfassen Sie ausgetauschte Komponenten</p>
                                        </div>
                                    </div>
            
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <!-- Maske -->
                                        <div class="bg-gradient-to-br from-blue-50 to-blue-25 border border-blue-200 rounded-xl p-4">
                                            <label class="block text-sm font-semibold text-blue-900 mb-3 flex items-center gap-2">
                                                <LayoutDashboard class="w-4 h-4"/>
                                                MASKE
                                            </label>
                                            <div class="space-y-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Alt</label>
                                                    <input 
                                                        type="text" 
                                                        placeholder="z.B. 6"
                                                        v-model="form.usedMaskIdentifier"
                                                        class="w-full rounded-lg border border-gray-300 bg-white py-2 px-3 text-sm text-gray-900 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition-colors" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Neu</label>
                                                    <input 
                                                        type="text" 
                                                        placeholder="z.B. 4"
                                                        v-model="form.newMaskIdentifier"
                                                        class="w-full rounded-lg border border-gray-300 bg-white py-2 px-3 text-sm text-gray-900 outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition-colors" />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Lungenautomat -->
                                        <div class="bg-gradient-to-br from-green-50 to-green-25 border border-green-200 rounded-xl p-4">
                                            <label class="block text-sm font-semibold text-green-900 mb-3 flex items-center gap-2">
                                                <LayoutDashboard class="w-4 h-4"/>
                                                LUNGENAUTOMAT
                                            </label>
                                            <div class="space-y-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Alt</label>
                                                    <input 
                                                        type="text" 
                                                        placeholder="z.B. 2"
                                                        v-model="form.usedRegulatorIdentifier"
                                                        class="w-full rounded-lg border border-gray-300 bg-white py-2 px-3 text-sm text-gray-900 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition-colors" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Neu</label>
                                                    <input 
                                                        type="text" 
                                                        placeholder="z.B. 3"
                                                        v-model="form.newRegulatorIdentifier"
                                                        class="w-full rounded-lg border border-gray-300 bg-white py-2 px-3 text-sm text-gray-900 outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition-colors" />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Flasche -->
                                        <div class="bg-gradient-to-br from-purple-50 to-purple-25 border border-purple-200 rounded-xl p-4">
                                            <label class="block text-sm font-semibold text-purple-900 mb-3 flex items-center gap-2">
                                                <LayoutDashboard class="w-4 h-4"/>
                                                FLASCHE
                                            </label>
                                            <div class="space-y-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-gray-500 mb-1">Alt</label>
                                                    <input 
                                                        type="text" 
                                                        placeholder="Alte Flaschennummer"
                                                        v-model="form.usedCylinderIdentifier"
                                                        class="w-full rounded-lg border border-gray-300 bg-white py-2 px-3 text-sm text-gray-900 outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 transition-colors" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>

                                <section class="bg-gradient-to-br from-orange-50 to-orange-25 border border-orange-200 rounded-xl p-4 mx-4">
                                    <div class="flex items-center gap-3 mb-6">
                                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-orange-900">Sicherheitsprüfungen</h3>
                                            <p class="text-sm text-orange-700">Wichtige Prüfungen vor Inbetriebnahme</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                        <div class="bg-white rounded-lg p-4 border border-orange-100">
                                            <label class="block text-sm font-semibold text-gray-700 mb-3">Flaschenfülldruck</label>
                                            <div class="space-y-2">
                                                <input 
                                                    type="number" 
                                                    v-model="form.check.fillPressure"
                                                    placeholder="300"
                                                    class="w-full rounded-lg border border-gray-300 bg-white py-2.5 px-3 text-sm text-gray-900 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition-colors" />
                                                <p class="text-xs text-green-600 font-medium">✓ Mindestanforderung: 270 bar</p>
                                            </div>
                                        </div>

                                        <div class="bg-white rounded-lg p-4 border border-orange-100">
                                            <label class="block text-sm font-semibold text-gray-700 mb-3">Hochdruckdichtprüfung</label>
                                            <div class="space-y-3">
                                                <div class="flex items-center gap-3 p-2">
                                                    <input 
                                                    type="checkbox" 
                                                    v-model="form.check.pressureTestPassed"
                                                    class="w-4 h-4 text-orange-600 rounded focus:ring-orange-500" />
                                                    <label class="text-sm font-medium text-gray-700">Prüfung bestanden</label>
                                                </div>
                                            
                                                <div class="space-y-2">
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-xs text-gray-500">Prüfzeit:</span>
                                                        <div class="flex items-center gap-2">
                                                            <button 
                                                                type="button"
                                                                @click="startPressureTestTimer"
                                                                :disabled="pressureTestTimer.active"
                                                                class="text-xs bg-orange-500 text-white px-2 py-1 rounded hover:bg-orange-600 disabled:bg-gray-300 transition-colors">
                                                                {{ pressureTestTimer.active ? `${pressureTestTimer.seconds}s` : 'Start 1 min' }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <p class="text-xs text-green-600 font-medium">✓ Max. 10 bar Druckverlust erlaubt</p>
                                                </div>
                                                <!--<p v-else class="text-xs text-gray-500">Max. 10 bar Druckverlust erlaubt</p>-->
                                            </div>
                                        </div>

                                        <div class="bg-white rounded-lg p-4 border border-orange-100">
                                            <label class="block text-sm font-semibold text-gray-700 mb-3">Warneinrichtung</label>
                                            <div class="space-y-3">
                                                <div class="flex items-center gap-3 p-2">
                                                    <input 
                                                        type="checkbox" 
                                                        v-model="form.check.warningDeviceOk"
                                                        class="w-4 h-4 text-orange-600 rounded focus:ring-orange-500" />
                                                    <label class="text-sm font-medium text-gray-700">Funktionsprüfung OK</label>
                                                </div>
                                                <div class="space-y-2">
                                                    <input 
                                                        type="number" 
                                                        v-model="form.check.warningPressure"
                                                        placeholder="55"
                                                        class="w-full rounded-lg border border-gray-300 bg-white py-2.5 px-3 text-sm text-gray-900 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100 transition-colors" />
                                                    <p class="text-xs text-green-600 font-medium">✓ Warnsignal bei 55 ±5 bar</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>

                                <div class="px-4 ">
                                    <button 
                                        type="submit"
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Wechsel speichern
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