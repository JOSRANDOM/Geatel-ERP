<template>
  <AppLayout>
    <h1 class="h3 mb-4">Dashboard — {{ $page.props.currentTenant }}</h1>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0">
          <div class="card-body">
            <p class="display-6 fw-bold text-primary mb-1">{{ usersCount }}</p>
            <p class="text-muted mb-0">Usuarios</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0">
          <div class="card-body">
            <p class="display-6 fw-bold text-secondary mb-1">{{ rolesCount }}</p>
            <p class="text-muted mb-0">Roles</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0">
          <div class="card-body">
            <p class="display-6 fw-bold text-success mb-1">{{ productsCount }}</p>
            <p class="text-muted mb-0">Productos</p>
          </div>
        </div>
      </div>
    </div>

    <div v-if="user" class="card shadow-sm mb-4">
      <div class="card-body">
        <p class="text-muted small mb-1">Usuario activo</p>
        <p class="fw-semibold mb-0">{{ user.name }}</p>
        <p class="text-muted small mb-2">{{ user.email }}</p>
        <span class="badge bg-primary me-1">{{ user.role?.name ?? 'Sin rol' }}</span>
        <span
          v-for="perm in user.role?.permissions ?? []"
          :key="perm.id"
          class="badge bg-success me-1"
        >
          {{ perm.slug }}
        </span>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-4">
        <Link href="/tenant/roles" class="card shadow-sm text-decoration-none text-center p-3 d-block border-secondary">
          <p class="fw-semibold text-secondary mb-0">Gestionar Roles</p>
        </Link>
      </div>
      <div class="col-md-4">
        <Link href="/tenant/users" class="card shadow-sm text-decoration-none text-center p-3 d-block border-primary">
          <p class="fw-semibold text-primary mb-0">Gestionar Usuarios</p>
        </Link>
      </div>
      <div class="col-md-4">
        <Link href="/tenant/products" class="card shadow-sm text-decoration-none text-center p-3 d-block border-success">
          <p class="fw-semibold text-success mb-0">Inventario</p>
        </Link>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Components/AppLayout.vue';

defineProps({
  user: Object,
  usersCount: Number,
  rolesCount: Number,
  productsCount: Number,
});
</script>
