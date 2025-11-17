<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Plus, Search, Filter, ArrowLeftRight } from 'lucide-vue-next';
import { ref, computed } from 'vue';

interface Props {
    breathingApparatuses: array;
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

</script>
<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-1">
            
            <div class="flex justify-center">
                <div class="w-full max-w-7xl">

                    <div class="bg-white rounded-xl p-4 mb-6">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <div>
                                        <h1 class="text-2xl font-bold text-gray-900">Atemschutzgeräte</h1>
                                        <p class="text-gray-500 mt-1">Übersicht aller Atemschutzgeräte</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <Link href="/breathing-apparatuses/create">
                                    <Button class="flex items-center gap-2 bg-green-600 hover:bg-green-700">
                                        <Plus class="w-4 h-4 text-white" />
                                        <span>Erfassen</span>
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                    
                    <ul v-if="breathingApparatuses.length > 0" class="space-y-2 p-4">

                        <li v-for="breathingApparatus in breathingApparatuses" :key="breathingApparatus.id" class="rounded-lg hover:shadow-md p-4 border border-gray-300">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                                <!-- Linke Seite: Inhalt -->
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0"></div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-semibold text-gray-900 truncate">{{ breathingApparatus.identifier }}</h3>
                                        <!-- Datum auf Mobile -->
                                        <div class="sm:hidden text-xs text-gray-400 mt-1">
                                            Aktualisiert: {{ formatDate(breathingApparatus.updated_at) }}
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col xs:flex-row items-start xs:items-center justify-between gap-3">
                                    <!-- Datum - nur auf Desktop -->
                                    <div class="hidden sm:block text-right mr-4">
                                        <div class="text-sm text-gray-600">Aktualisiert am</div>
                                        <div class="text-xs text-gray-400">{{ formatDate(breathingApparatus.updated_at) }}</div>
                                    </div>

                                    <div class="flex items-center gap-2 w-full xs:w-auto">
                                        <!-- Edit Button -->
                                        <Link 
                                            :href="`/breathing-apparatuses/${breathingApparatus.id}/edit`"
                                            class="inline-flex items-center justify-center gap-1 px-3 py-1.5 text-sm text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg border border-blue-200 transition-colors duration-200 flex-1 xs:flex-none justify-center">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            <span class="hidden xs:inline">Bearbeiten</span>
                                        </Link>
                                        
                                        <button 
                                            @click="deleteBreathingApparatus(breathingApparatus)"
                                            class="inline-flex items-center justify-center gap-1 px-3 py-1.5 text-sm text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg border border-red-200 transition-colors duration-200 flex-1 xs:flex-none justify-center">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            <span class="hidden xs:inline">Löschen</span>
                                        </button>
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
                    </div>

                </div>
                
            </div>

            
            
        </div>
    </AppLayout>
</template>