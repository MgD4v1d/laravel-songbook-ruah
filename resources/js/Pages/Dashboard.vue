<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    choir: String,
    nextMonth: String,
    nextRoster: Object,
    upcoming: Array,
});

// 'T00:00' para que JS no la tome como UTC y la recorra un día
const formatDate = (d) =>
    new Date(d + 'T00:00').toLocaleDateString('es-MX', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
    });
const monthLabel = (d) =>
    new Date(d + 'T00:00').toLocaleDateString('es-MX', { month: 'long', year: 'numeric' });
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <div class="stats stats-vertical lg:stats-horizontal shadow w-full">
                    <Link :href="route('admin.songs.index')" class="stat hover:bg-base-200">
                        <div class="stat-title">Canciones</div>
                        <div class="stat-value text-primary">{{ stats.total_songs }}</div>
                        <div class="stat-desc">En el cancionero</div>
                    </Link>
                    <Link
                        :href="route('admin.songs.index', { season: 'general' })"
                        class="stat hover:bg-base-200"
                    >
                        <div class="stat-title">De uso general</div>
                        <div class="stat-value">{{ stats.general }}</div>
                        <div class="stat-desc">Para cualquier tiempo · ver lista</div>
                    </Link>
                    <Link :href="route('admin.members.index')" class="stat hover:bg-base-200">
                        <div class="stat-title">Miembros activos</div>
                        <div class="stat-value text-secondary">{{ stats.active_members }}</div>
                        <div class="stat-desc">Pueden ver el rol en la app</div>
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card bg-base-100 shadow-xl">
                        <div class="card-body">
                            <h2 class="card-title">
                                <i class="ri-calendar-check-line"></i>
                                Rol de {{ monthLabel(nextMonth) }}
                            </h2>
                            <p v-if="nextRoster?.status === 'published'" class="text-success">
                                Publicado.
                            </p>
                            <template v-else-if="nextRoster">
                                <p class="text-warning">Subido, pero sin publicar.</p>
                                <div class="card-actions justify-end">
                                    <Link
                                        :href="route('admin.rosters.edit', nextRoster.id)"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Revisar y publicar
                                    </Link>
                                </div>
                            </template>
                            <template v-else>
                                <p class="text-error">Todavía no se ha subido.</p>
                                <div class="card-actions justify-end">
                                    <Link
                                        :href="route('admin.rosters.create')"
                                        class="btn btn-primary btn-sm"
                                        >Subir rol</Link
                                    >
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-xl">
                        <div class="card-body">
                            <h2 class="card-title">
                                <i class="ri-music-2-line"></i>
                                Próximas misas de {{ choir }}
                            </h2>
                            <ul v-if="upcoming.length" class="divide-y">
                                <li
                                    v-for="e in upcoming"
                                    :key="e.date + e.time"
                                    class="py-2 flex justify-between gap-4"
                                >
                                    <span class="capitalize"
                                        >{{ formatDate(e.date) }} · {{ e.time.slice(0, 5) }}</span
                                    >
                                    <span class="text-sm text-gray-500 text-right">{{
                                        e.celebration
                                    }}</span>
                                </li>
                            </ul>
                            <p v-else class="text-gray-500">
                                No hay misas publicadas próximamente.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
