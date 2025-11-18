<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Plus, Search, ChevronRight } from 'lucide-vue-next';

interface Props {
    users: Array<any>;
}

const props = defineProps<Props>();

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleDateString('de-DE')
}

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
                                        <h1 class="text-2xl font-bold text-gray-900">Benutzer</h1>
                                        <p class="text-gray-500 mt-1">Übersicht aller Benutzer</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <Link href="/users/create">
                                    <Button class="flex items-center gap-2 bg-green-600 hover:bg-green-700">
                                        <Plus class="w-4 h-4 text-white" />
                                        <span>Anlegen</span>
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>

                    <div v-if="users.length > 0" class="bg-white p-4">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">{{ users.length }}</span> 
                                {{ users.length === 1 ? 'Benutzer' : 'Benutzer' }}
                            </p>
                        </div>
                    </div>

                    <ul v-if="users.length > 0" class="space-y-2 p-4">
                        
                        <li v-for="user in users" :key="user.id" class="rounded-lg hover:shadow-md p-4 border border-gray-300">
                            <Link :href="'/users/' + user.id + '/show'" class="block">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ user.name }}</h3>
                                        <div class="flex gap-1 mt-1">
                                            <span v-for="role in user.roles" :key="role" class="inline-block px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-md">
                                                {{ role }}
                                            </span>
                                            <span  v-if="user.roles.length === 0" class="inline-block px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full">
                                                Keine Rolle
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex">
                                    <div class="text-right mr-4">
                                        <div class="text-sm text-gray-600">Aktualisiert am</div>
                                        <div class="text-xs text-gray-400">{{ formatDate(user.updated_at) }}</div>
                                    </div>
                                    <div class="flex text-right items-center">
                                        <ChevronRight class="text-gray-600 w-6 h-6"/>
                                    </div>
                                </div>
                            </div>
                            </Link>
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