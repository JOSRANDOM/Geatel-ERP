<template>
  <div class="min-vh-100 bg-light">
    <nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom shadow-sm px-3">
      <div class="container-fluid">

        <!-- Brand -->
        <Link href="/" class="navbar-brand fw-bold text-primary me-0">Geatel ERP</Link>

        <!-- Tenant dropdown (solo cuando hay tenant activo) -->
        <template v-if="$page.props.currentTenant">
          <span class="text-muted mx-2 d-none d-sm-inline">|</span>

          <div class="position-relative" ref="dropdownRef">
            <!-- Backdrop invisible para cerrar al hacer clic fuera -->
            <div
              v-if="dropdownOpen"
              class="position-fixed top-0 start-0 w-100 h-100"
              style="z-index: 99"
              @click="dropdownOpen = false"
            />

            <button
              @click="dropdownOpen = !dropdownOpen"
              class="btn btn-link p-0 text-decoration-none fw-semibold text-dark d-flex align-items-center gap-1"
              style="z-index: 100; position: relative"
            >
              {{ $page.props.currentTenant }}
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="14" height="14"
                fill="currentColor"
                viewBox="0 0 16 16"
                :style="{ transform: dropdownOpen ? 'rotate(180deg)' : 'rotate(0)', transition: 'transform .2s' }"
              >
                <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
              </svg>
            </button>

            <ul
              v-show="dropdownOpen"
              class="dropdown-menu shadow border-0 py-1"
              style="z-index: 100; min-width: 220px; display: block; top: calc(100% + 8px); left: 0"
            >
              <li class="px-3 py-1">
                <small class="text-muted text-uppercase fw-semibold" style="font-size:.7rem;letter-spacing:.05em">
                  Cambiar empresa
                </small>
              </li>
              <li><hr class="dropdown-divider my-1"></li>
              <li v-for="tenant in $page.props.tenants" :key="tenant.id">
                <button
                  @click="switchTenant(tenant)"
                  class="dropdown-item d-flex align-items-center gap-2 py-2"
                  :class="{ 'active': tenant.name === $page.props.currentTenant }"
                >
                  <span
                    class="rounded-2 d-inline-flex align-items-center justify-content-center fw-bold small flex-shrink-0"
                    style="width:26px;height:26px;background:rgba(13,110,253,.1);color:#0d6efd;font-size:.7rem"
                  >
                    {{ tenant.name.slice(0, 2).toUpperCase() }}
                  </span>
                  {{ tenant.name }}
                  <svg
                    v-if="tenant.name === $page.props.currentTenant"
                    xmlns="http://www.w3.org/2000/svg"
                    width="14" height="14"
                    fill="currentColor"
                    class="ms-auto text-primary"
                    viewBox="0 0 16 16"
                  >
                    <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                  </svg>
                </button>
              </li>
            </ul>
          </div>
        </template>

        <!-- Nav links (solo dentro de un tenant) -->
        <div class="d-flex align-items-center gap-3 ms-4" v-if="$page.props.currentTenant">
          <Link href="/tenant/dashboard" class="nav-link p-0 small">Dashboard</Link>
          <Link href="/tenant/roles"     class="nav-link p-0 small">Roles</Link>
          <Link href="/tenant/users"     class="nav-link p-0 small">Usuarios</Link>
          <Link href="/tenant/products"  class="nav-link p-0 small">Productos</Link>
        </div>

        <!-- Salir del tenant -->
        <div class="ms-auto" v-if="$page.props.currentTenant">
          <button @click="exitTenant" class="btn btn-sm btn-outline-danger">
            Salir del tenant
          </button>
        </div>

      </div>
    </nav>

    <!-- Flash messages -->
    <div
      v-if="$page.props.flash?.success && !dismissed.success"
      class="alert alert-success alert-dismissible mb-0 rounded-0 border-0 border-bottom"
      role="alert"
    >
      {{ $page.props.flash.success }}
      <button type="button" class="btn-close" aria-label="Close" @click="dismissed.success = true" />
    </div>
    <div
      v-if="$page.props.flash?.error && !dismissed.error"
      class="alert alert-danger alert-dismissible mb-0 rounded-0 border-0 border-bottom"
      role="alert"
    >
      {{ $page.props.flash.error }}
      <button type="button" class="btn-close" aria-label="Close" @click="dismissed.error = true" />
    </div>

    <main class="container py-4">
      <slot />
    </main>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const dropdownOpen = ref(false);
const page = usePage();

const dismissed = reactive({ success: false, error: false });

// Resetear dismissed cuando llegan nuevos flash messages
watch(
  () => page.props.flash,
  () => { dismissed.success = false; dismissed.error = false; },
  { deep: true }
);

function switchTenant(tenant) {
  dropdownOpen.value = false;
  router.post(`/tenants/${tenant.id}/enter`);
}

function exitTenant() {
  router.post('/tenant/exit');
}
</script>
