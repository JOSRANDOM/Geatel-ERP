<template>
  <AppLayout>
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0">Roles</h1>
      <Link href="/tenant/roles/create" class="btn btn-secondary btn-sm">
        + Nuevo rol
      </Link>
    </div>

    <div class="card shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th>Rol</th>
              <th>Permisos</th>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="role in roles" :key="role.id">
              <td class="fw-medium align-middle">{{ role.name }}</td>
              <td class="align-middle">
                <span v-for="perm in role.permissions" :key="perm.id"
                  class="badge bg-secondary me-1">
                  {{ perm.slug }}
                </span>
                <span v-if="role.permissions.length === 0" class="text-muted small">Sin permisos</span>
              </td>
              <td class="text-end align-middle">
                <Link :href="`/tenant/roles/${role.id}/edit`" class="btn btn-outline-primary btn-sm me-1">Editar</Link>
                <button @click="destroy(role)" class="btn btn-outline-danger btn-sm">Eliminar</button>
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

defineProps({ roles: Array });

function destroy(role) {
  if (confirm(`¿Eliminar el rol «${role.name}»?`)) {
    router.delete(`/tenant/roles/${role.id}`);
  }
}
</script>
