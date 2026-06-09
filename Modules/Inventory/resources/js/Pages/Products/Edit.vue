<template>
  <AppLayout>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h1 class="h3 mb-4">Editar producto</h1>

        <div class="card shadow-sm">
          <div class="card-body">
            <form @submit.prevent="submit">
              <div class="mb-3">
                <label class="form-label fw-medium">Nombre <span class="text-danger">*</span></label>
                <input v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': form.errors.name }" required>
                <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">SKU <span class="text-danger">*</span></label>
                <input v-model="form.sku" type="text" class="form-control font-monospace" :class="{ 'is-invalid': form.errors.sku }" required>
                <div v-if="form.errors.sku" class="invalid-feedback">{{ form.errors.sku }}</div>
              </div>
              <div class="row g-3 mb-3">
                <div class="col">
                  <label class="form-label fw-medium">Precio <span class="text-danger">*</span></label>
                  <input v-model="form.price" type="number" step="0.01" min="0" class="form-control" required>
                </div>
                <div class="col">
                  <label class="form-label fw-medium">Stock <span class="text-danger">*</span></label>
                  <input v-model="form.stock" type="number" min="0" class="form-control" required>
                </div>
              </div>
              <div class="d-flex gap-2 mt-4">
                <button type="submit" :disabled="form.processing" class="btn btn-success">Guardar</button>
                <Link href="/tenant/products" class="btn btn-outline-secondary">Cancelar</Link>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Components/AppLayout.vue';

const props = defineProps({ product: Object });

const form = useForm({
  name: props.product.name,
  sku: props.product.sku,
  price: props.product.price,
  stock: props.product.stock,
});

function submit() {
  form.put(`/tenant/products/${props.product.id}`);
}
</script>
