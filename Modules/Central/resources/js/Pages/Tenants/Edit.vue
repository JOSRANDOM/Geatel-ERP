<template>
  <AppLayout>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h1 class="h3 mb-4">Editar empresa</h1>

        <div class="card shadow-sm">
          <div class="card-body">
            <form @submit.prevent="submit">
              <div class="mb-3">
                <label class="form-label fw-medium">Nombre <span class="text-danger">*</span></label>
                <input v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': form.errors.name }" required>
                <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium">Email de contacto</label>
                <input v-model="form.email" type="email" class="form-control" :class="{ 'is-invalid': form.errors.email }">
                <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
              </div>

              <div class="d-flex gap-2 mt-4">
                <button type="submit" :disabled="form.processing" class="btn btn-primary">Guardar cambios</button>
                <Link href="/" class="btn btn-outline-secondary">Cancelar</Link>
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

const props = defineProps({ tenant: Object });

const form = useForm({
  name: props.tenant.name,
  email: props.tenant.email ?? '',
});

function submit() {
  form.put(`/tenants/${props.tenant.id}`);
}
</script>
