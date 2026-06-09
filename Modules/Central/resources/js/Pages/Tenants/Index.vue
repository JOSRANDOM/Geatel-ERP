<template>
  <AppLayout>
    <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
        <h1 class="h3 mb-1">Empresas</h1>
        <p class="text-muted small mb-0">Selecciona una empresa para ingresar a su entorno</p>
      </div>
      <Link href="/tenants/create" class="btn btn-primary">
        + Nueva empresa
      </Link>
    </div>

    <div v-if="tenants.length === 0" class="text-center py-5 text-muted">
      <p class="fs-1 mb-2">🏢</p>
      <p class="mb-3">No hay empresas registradas aún.</p>
      <Link href="/tenants/create" class="btn btn-primary">Crear primera empresa</Link>
    </div>

    <div v-else class="row g-4">
      <div v-for="(tenant, i) in tenants" :key="tenant.id" class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 tenant-card">
          <div class="card-body d-flex flex-column p-4">

            <div class="d-flex align-items-center gap-3 mb-3">
              <div
                class="tenant-avatar rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                :class="`avatar-${colorFor(i)}`"
              >
                <span class="fw-bold fs-5">{{ initials(tenant.name) }}</span>
              </div>
              <div class="overflow-hidden">
                <h5 class="card-title mb-0 text-truncate fw-semibold">{{ tenant.name }}</h5>
                <small class="text-muted">{{ tenant.email ?? '—' }}</small>
              </div>
            </div>

            <div class="mb-4">
              <code class="small text-muted bg-light px-2 py-1 rounded">{{ tenant.db_name }}</code>
            </div>

            <div class="mt-auto">
              <button
                @click="enter(tenant)"
                class="btn w-100 mb-2 fw-medium"
                :class="`btn-${colorFor(i)}`"
              >
                Ingresar →
              </button>
              <div class="d-flex gap-2">
                <Link :href="`/tenants/${tenant.id}/edit`" class="btn btn-outline-secondary btn-sm flex-fill">
                  Editar
                </Link>
                <button @click="destroy(tenant)" class="btn btn-outline-danger btn-sm flex-fill">
                  Eliminar
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Components/AppLayout.vue';

defineProps({ tenants: Array });

const COLORS = ['primary', 'success', 'info', 'warning', 'secondary'];

function colorFor(index) {
  return COLORS[index % COLORS.length];
}

function initials(name) {
  return name
    .split(' ')
    .slice(0, 2)
    .map(w => w[0])
    .join('')
    .toUpperCase();
}

function enter(tenant) {
  router.post(`/tenants/${tenant.id}/enter`);
}

function destroy(tenant) {
  if (confirm(`¿Eliminar «${tenant.name}» y su base de datos? Esta acción no se puede deshacer.`)) {
    router.delete(`/tenants/${tenant.id}`);
  }
}
</script>

<style scoped>
.tenant-card {
  transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.tenant-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1) !important;
}

.tenant-avatar {
  width: 48px;
  height: 48px;
}

.avatar-primary  { background: rgba(13,110,253,.12); color: #0d6efd; }
.avatar-success  { background: rgba(25,135, 84,.12); color: #198754; }
.avatar-info     { background: rgba(13,202,240,.15); color: #0dcaf0; }
.avatar-warning  { background: rgba(255,193,  7,.15); color: #d39e00; }
.avatar-secondary{ background: rgba(108,117,125,.12); color: #6c757d; }
</style>
