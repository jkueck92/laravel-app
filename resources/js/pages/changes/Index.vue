<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Plus, Search, Filter, ArrowLeftRight, Check, X } from 'lucide-vue-next';
import { ref, computed } from 'vue';

interface Props {
    changes: array;
}

const props = defineProps<Props>();

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('de-DE')
}

const formatTime = (dateString) => {
    return new Date(dateString).toLocaleTimeString('de-DE', { 
        hour: '2-digit', 
        minute: '2-digit' 
    })
}

// Filter-Logik
const searchTerm = ref('');
const selectedVehicle = ref('');
const selectedApparatus = ref('');
const dateFilter = ref('');

// Einzigartige Werte für Filter-Dropdowns
const uniqueVehicles = computed(() => {
    return [...new Set(props.changes.map(change => change.vehicle.description))];
});

const uniqueApparatus = computed(() => {
    return [...new Set(props.changes.map(change => change.breathing_apparatus.identifier))];
});

// Gefilterte Änderungen
const filteredChanges = computed(() => {
    return props.changes.filter(change => {
        const matchesSearch = !searchTerm.value || 
            change.breathing_apparatus.identifier.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
            change.vehicle.description.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
            change.user.name.toLowerCase().includes(searchTerm.value.toLowerCase());
        
        const matchesVehicle = !selectedVehicle.value || 
            change.vehicle.description === selectedVehicle.value;
        
        const matchesApparatus = !selectedApparatus.value || 
            change.breathing_apparatus.identifier === selectedApparatus.value;
        
        const matchesDate = !dateFilter.value || 
            formatDate(change.created_at) === dateFilter.value;
        
        return matchesSearch && matchesVehicle && matchesApparatus && matchesDate;
    });
});

// Filter zurücksetzen
const resetFilters = () => {
    searchTerm.value = '';
    selectedVehicle.value = '';
    selectedApparatus.value = '';
    dateFilter.value = '';
};

</script>
<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-1">
            
            <div class="flex justify-center">
                <div class="w-full max-w-7xl">
                    
                    <div class="bg-white rounded-xl p-4">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <div>
                                        <h1 class="text-2xl font-bold text-gray-900">Komponentenwechsel</h1>
                                        <p class="text-gray-500 mt-1">Übersicht aller durchgeführten Wechsel</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <Link href="/changes/create">
                                    <Button class="flex items-center gap-2 bg-green-600 hover:bg-green-700">
                                        <Plus class="w-4 h-4 text-white" />
                                        <span>Anlegen</span>
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filter-Section -->
                    <div class="bg-white rounded-xl mb-6 border border-gray-300 m-4 p-4">
                        <div class="flex items-center gap-2 mb-4">
                            <Filter class="w-5 h-5 text-gray-600" />
                            <h2 class="text-lg font-semibold text-gray-900">Filter</h2>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Suchfeld -->
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                                <input
                                    v-model="searchTerm"
                                    type="text"
                                    placeholder="Suche nach Gerät, Fahrzeug oder Benutzer..."
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                />
                            </div>

                            <!-- Filter-Reihe -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <!-- Fahrzeug-Filter -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Fahrzeug</label>
                                    <select 
                                        v-model="selectedVehicle"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    >
                                        <option value="">Alle Fahrzeuge</option>
                                        <option v-for="vehicle in uniqueVehicles" :key="vehicle" :value="vehicle">
                                            {{ vehicle }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Geräte-Filter -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Atemschutzgerät</label>
                                    <select 
                                        v-model="selectedApparatus"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    >
                                        <option value="">Alle Geräte</option>
                                        <option v-for="apparatus in uniqueApparatus" :key="apparatus" :value="apparatus">
                                            {{ apparatus }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Datum-Filter -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Datum</label>
                                    <input
                                        v-model="dateFilter"
                                        type="date"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    />
                                </div>
                            </div>

                            <!-- Filter-Aktionen -->
                            <div class="flex flex-col sm:flex-row gap-2 justify-between items-center pt-2">
                                <div class="text-sm text-gray-600">
                                    {{ filteredChanges.length }} von {{ changes.length }} Einträgen
                                </div>
                                <Button 
                                    @click="resetFilters"
                                    variant="outline" 
                                    class="flex items-center gap-2"
                                >
                                    Filter zurücksetzen
                                </Button>
                            </div>
                        </div>
                    </div>

                    <ul v-if="filteredChanges.length > 0" class="space-y-2 p-4">

                        <li v-for="change in filteredChanges" :key="change.id" class="rounded-xl hover:shadow-md transition-shadow duration-200 p-6 border border-gray-300">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                    <h3 class="text-lg font-semibold text-gray-900">Komponentenwechsel</h3>
                                </div>
                                <p class="text-sm text-gray-500">Durchgeführt von {{ change.user.name }}</p>
                                </div>
                                <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">{{ formatDate(change.created_at) }}</div>
                                <div class="text-xs text-gray-400">{{ formatTime(change.created_at) }}</div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                <!-- Geräteinformationen -->
                                <div class="lg:col-span-1">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                    </svg>
                                    Gerätedaten
                                    </h4>
                                    <div class="space-y-3">
                                    <div>
                                        <label class="text-xs font-medium text-gray-500">Atemschutzgerät</label>
                                        <p class="text-sm font-semibold text-gray-900">{{ change.breathing_apparatus.identifier }}</p>
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-gray-500">Fahrzeug</label>
                                        <p class="text-sm font-semibold text-gray-900">{{ change.vehicle.description }}</p>
                                    </div>
                                    </div>
                                </div>
                                </div>

                                <!-- Komponentenwechsel -->
                                <div class="lg:col-span-2">
                                    <h4 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                                        <ArrowLeftRight class="w-4 h-4"/>
                                        Ausgetauschte Komponenten
                                    </h4>
                                
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <!-- Maske -->
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <div class="flex mb-3">
                                                <span class="font-semibold text-gray-900 text-sm">MASKE</span>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="text-gray-500">Alt:</span>
                                                    <Badge class="font-mono font-semibold text-sm bg-red-400"># {{ change.used_mask_identifier }}</Badge>
                                                </div>
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="text-gray-500">Neu:</span>
                                                    <Badge class="font-mono font-semibold text-sm bg-green-400"># {{ change.new_mask_identifier }}</Badge>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Lungenautomat -->
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <div class="flex mb-3">
                                                <span class="font-semibold text-gray-900 text-sm">LUNGENAUTOMAT</span>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="text-gray-500">Alt:</span>
                                                    <Badge class="font-mono font-semibold text-sm bg-red-400"># {{ change.used_regulator_identifier }}</Badge>
                                                </div>
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="text-gray-500">Neu:</span>
                                                    <Badge class="font-mono font-semibold text-sm bg-green-400"># {{ change.new_regulator_identifier }}</Badge>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Flasche -->
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <div class="flex mb-3">
                                                <span class="font-semibold text-gray-900 text-sm">FLASCHE</span>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="flex justify-between items-center text-sm">
                                                    <span class="text-gray-500">Alt:</span>
                                                    <Badge class="font-mono font-semibold text-sm bg-red-400"># {{ change.used_cylinder_identifier }}</Badge>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- NEU: Geräte-Check Abschnitt -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <h4 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                                    <Check class="w-4 h-4"/>
                                    Geräte-Check
                                </h4>
                                
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                    <!-- Flaschenfülldruck -->
                                    <div class="bg-gradient-to-br from-amber-50 to-amber-25 border border-amber-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-xs font-semibold text-amber-900">FÜLLDRUCK</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-lg font-bold text-amber-700">{{ change.check?.fill_pressure || '–' }} bar</span>
                                            <Badge v-if="change.check?.fill_pressure >= 270" class="bg-green-100 text-green-800 text-xs">
                                                OK
                                            </Badge>
                                            <Badge v-else class="bg-red-100 text-red-800 text-xs">
                                                MIN
                                            </Badge>
                                        </div>
                                        <p class="text-xs text-amber-600 mt-1">Mindestanforderung: 270 bar</p>
                                    </div>

                                    <!-- Hochdruckdichtprüfung -->
                                    <div class="bg-gradient-to-br from-red-50 to-red-25 border border-red-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-xs font-semibold text-red-900">DICHTPRÜFUNG</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <div class="flex items-center gap-2">
                                                <Check v-if="change.check?.pressure_test_passed" class="w-4 h-4 text-green-600" />
                                                <X v-else class="w-4 h-4 text-red-600" />
                                                <span class="text-sm font-medium text-gray-700">
                                                    {{ change.check?.pressure_test_passed ? 'Bestanden' : 'Nicht bestanden' }}
                                                </span>
                                            </div>
                                        </div>
                                        <p class="text-xs text-red-600 mt-1">Max. 10 bar Druckverlust</p>
                                    </div>

                                    <!-- Warneinrichtung -->
                                    <div class="bg-gradient-to-br from-emerald-50 to-emerald-25 border border-emerald-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-xs font-semibold text-emerald-900">WARNEINRICHTUNG</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <div class="flex items-center gap-2">
                                                <Check v-if="change.check?.warning_device_ok" class="w-4 h-4 text-green-600" />
                                                <X v-else class="w-4 h-4 text-red-600" />
                                                <span class="text-sm font-medium text-gray-700">
                                                    {{ change.check?.warning_device_ok ? 'Funktion OK' : 'Fehlerhaft' }}
                                                </span>
                                            </div>
                                        </div>
                                        <p class="text-xs text-emerald-600 mt-1">Funktionsprüfung</p>
                                    </div>

                                    <!-- Warndruck -->
                                    <div class="bg-gradient-to-br from-indigo-50 to-indigo-25 border border-indigo-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-xs font-semibold text-indigo-900">WARNDRUCK</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-lg font-bold text-indigo-700">{{ change.check?.warning_pressure || '–' }} bar</span>
                                            <Badge v-if="change.check?.warning_pressure >= 50 && change.check?.warning_pressure <= 60" class="bg-green-100 text-green-800 text-xs">
                                                OK
                                            </Badge>
                                            <Badge v-else-if="change.check?.warning_pressure" class="bg-red-100 text-red-800 text-xs">
                                                AUßERH.
                                            </Badge>
                                        </div>
                                        <p class="text-xs text-indigo-600 mt-1">Soll: 55 ±5 bar</p>
                                    </div>
                                </div>
                            </div>
                        </li>

                    </ul>
                    <div v-else class="m-4 text-center py-12 bg-white rounded-xl border border-gray-200">
                        <div class="text-gray-400 mb-4">
                            <Search class="w-12 h-12 mx-auto" />
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Keine Einträge gefunden</h3>
                        <p class="text-gray-600 mb-4">Versuchen Sie, Ihre Filterkriterien anzupassen</p>
                        <Button @click="resetFilters" variant="outline">
                            Alle Filter zurücksetzen
                        </Button>
                    </div>

                </div>
                
            </div>

            
            
        </div>
    </AppLayout>
</template>