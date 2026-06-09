<template>
  <AppLayout>
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0">Productos</h1>
      <Link href="/tenant/products/create" class="btn btn-success btn-sm">
        + Nuevo producto
      </Link>
    </div>

    <div class="card shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th>Nombre</th>
              <th>SKU</th>
              <th class="text-end">Precio</th>
              <th class="text-end">Stock</th>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id">
              <td class="fw-medium align-middle">{{ product.name }}</td>
              <td class="font-monospace small text-muted align-middle">{{ product.sku }}</td>
              <td class="text-end align-middle">S/ {{ Number(product.price).toFixed(2) }}</td>
              <td class="text-end align-middle">
                <span :class="product.stock < 10 ? 'text-danger fw-medium' : 'text-dark'">
                  {{ product.stock }}
                </span>
              </td>
              <td class="text-end align-middle">
                <Link :href="`/tenant/products/${product.id}/edit`" class="btn btn-outline-primary btn-sm me-1">Editar</Link>
                <button @click="destroy(product)" class="btn btn-outline-danger btn-sm">Eliminar</button>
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

defineProps({ products: Array });

function destroy(product) {
  if (confirm(`¿Eliminar «${product.name}»?`)) {
    router.delete(`/tenant/products/${product.id}`);
  }
}
</script>
