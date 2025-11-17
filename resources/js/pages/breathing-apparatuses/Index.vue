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
                    
                    <ul v-if="breathingApparatuses.length > 0" class="space-y-4 p-4">

                        <li v-for="breathingApparatus in breathingApparatuses" :key="breathingApparatus.id" class="rounded-lg hover:shadow-md p-4 border border-gray-300">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ breathingApparatus.identifier }}</h3>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-gray-600">Aktualisert am</div>
                                    <div class="text-xs text-gray-400">{{ formatDate(breathingApparatus.updated_at) }}</div>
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