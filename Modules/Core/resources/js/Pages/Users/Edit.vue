<template>
  <AppLayout>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h1 class="h3 mb-4">Editar usuario</h1>

        <div class="card shadow-sm">
          <div class="card-body">
            <form @submit.prevent="submit">
              <div class="mb-3">
                <label class="form-label fw-medium">Nombre <span class="text-danger">*</span></label>
                <input v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': form.errors.name }" required>
                <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                <input v-model="form.email" type="email" class="form-control" :class="{ 'is-invalid': form.errors.email }" required>
                <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">
                  Nueva contraseña
                  <span class="text-muted small">(dejar vacío para no cambiar)</span>
                </label>
                <input v-model="form.password" type="password" class="form-control">
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Rol</label>
                <select v-model="form.role_id" class="form-select">
                  <option :value="null">Sin rol</option>
                  <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                </select>
              </div>
              <div class="d-flex gap-2 mt-4">
                <button type="submit" :disabled="form.processing" class="btn btn-primary">Guardar</button>
                <Link href="/tenant/users" class="btn btn-outline-secondary">Cancelar</Link>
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

const props = defineProps({ user: Object, roles: Array });

const form = useForm({
  name: props.user.name,
  email: props.user.email,
  password: '',
  role_id: props.user.role_id,
});

function submit() {
  form.put(`/tenant/users/${props.user.id}`);
}
</script>
