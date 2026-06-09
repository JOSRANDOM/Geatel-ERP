<template>
  <AppLayout>
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0">Usuarios</h1>
      <Link href="/tenant/users/create" class="btn btn-primary btn-sm">
        + Nuevo usuario
      </Link>
    </div>

    <div class="card shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th>Nombre</th>
              <th>Email</th>
              <th>Rol</th>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="user in users" :key="user.id">
              <td class="fw-medium align-middle">{{ user.name }}</td>
              <td class="text-muted align-middle">{{ user.email }}</td>
              <td class="align-middle">
                <span class="badge bg-primary">{{ user.role?.name ?? 'Sin rol' }}</span>
              </td>
              <td class="text-end align-middle">
                <button @click="switchUser(user)" class="btn btn-success btn-sm me-1">Usar</button>
                <Link :href="`/tenant/users/${user.id}/edit`" class="btn btn-outline-primary btn-sm me-1">Editar</Link>
                <button @click="destroy(user)" class="btn btn-outline-danger btn-sm">Eliminar</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Components/AppLayout.vue';

defineProps({ users: Array });

function switchUser(user) {
  router.post(`/tenant/users/${user.id}/switch`);
}

function destroy(user) {
  if (confirm(`¿Eliminar al usuario «${user.name}»?`)) {
    router.delete(`/tenant/users/${user.id}`);
  }
}
</script>
