<template>
  <AppLayout>
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-6">

        <div class="mb-4">
          <h1 class="h3 mb-1">Nueva empresa</h1>
          <p class="text-muted small mb-0">Se creará la base de datos, los permisos base y el usuario administrador.</p>
        </div>

        <form @submit.prevent="submit">

          <!-- Datos de la empresa -->
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-semibold py-3 border-bottom">
              Datos de la empresa
            </div>
            <div class="card-body p-4">
              <div class="mb-3">
                <label class="form-label fw-medium">Nombre <span class="text-danger">*</span></label>
                <input
                  v-model="form.name"
                  type="text"
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.name }"
                  placeholder="Ej: Acme Corporation"
                  required
                >
                <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
              </div>

              <div class="mb-0">
                <label class="form-label fw-medium">Email de contacto</label>
                <input
                  v-model="form.email"
                  type="email"
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.email }"
                  placeholder="contacto@empresa.com"
                >
                <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
              </div>
            </div>
          </div>

          <!-- Usuario administrador -->
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-semibold py-3 border-bottom d-flex align-items-center gap-2">
              <span class="badge bg-primary rounded-pill">Admin</span>
              Usuario administrador
            </div>
            <div class="card-body p-4">
              <div class="mb-3">
                <label class="form-label fw-medium">Nombre <span class="text-danger">*</span></label>
                <input
                  v-model="form.admin_name"
                  type="text"
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.admin_name }"
                  placeholder="Nombre completo"
                  required
                >
                <div v-if="form.errors.admin_name" class="invalid-feedback">{{ form.errors.admin_name }}</div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                <input
                  v-model="form.admin_email"
                  type="email"
                  class="form-control"
                  :class="{ 'is-invalid': form.errors.admin_email }"
                  placeholder="admin@empresa.com"
                  required
                >
                <div v-if="form.errors.admin_email" class="invalid-feedback">{{ form.errors.admin_email }}</div>
              </div>

              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label fw-medium">Contraseña <span class="text-danger">*</span></label>
                  <input
                    v-model="form.admin_password"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.admin_password }"
                    placeholder="Mínimo 8 caracteres"
                    required
                  >
                  <div v-if="form.errors.admin_password" class="invalid-feedback">{{ form.errors.admin_password }}</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label fw-medium">Confirmar contraseña <span class="text-danger">*</span></label>
                  <input
                    v-model="form.admin_password_confirmation"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.admin_password_confirmation }"
                    placeholder="Repetir contraseña"
                    required
                  >
                  <div v-if="form.errors.admin_password_confirmation" class="invalid-feedback">{{ form.errors.admin_password_confirmation }}</div>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" :disabled="form.processing" class="btn btn-primary px-4">
              <span v-if="form.processing" class="spinner-border spinner-border-sm me-1" role="status" />
              Crear empresa
            </button>
            <Link href="/" class="btn btn-outline-secondary">Cancelar</Link>
          </div>

        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Components/AppLayout.vue';

const form = useForm({
  name:                        '',
  email:                       '',
  admin_name:                  '',
  admin_email:                 '',
  admin_password:              '',
  admin_password_confirmation: '',
});

function submit() {
  form.post('/tenants');
}
</script>
