<template>
  <AppLayout>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h1 class="h3 mb-4">Editar rol</h1>

        <div class="card shadow-sm">
          <div class="card-body">
            <form @submit.prevent="submit">
              <div class="mb-3">
                <label class="form-label fw-medium">Nombre <span class="text-danger">*</span></label>
                <input v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': form.errors.name }" required>
                <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium">Permisos</label>
                <div v-for="perm in permissions" :key="perm.id" class="form-check mb-1">
                  <input
                    type="checkbox"
                    class="form-check-input"
                    :value="perm.id"
                    v-model="form.permissions"
                    :id="`perm-${perm.id}`"
                  >
                  <label class="form-check-label small" :for="`perm-${perm.id}`">
                    {{ perm.name }} <span class="text-muted">({{ perm.slug }})</span>
                  </label>
                </div>
              </div>

              <div class="d-flex gap-2 mt-4">
                <button type="submit" :disabled="form.processing" class="btn btn-secondary">Guardar</button>
                <Link href="/tenant/roles" class="btn btn-outline-secondary">Cancelar</Link>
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

const props = defineProps({ role: Object, permissions: Array });

const form = useForm({
  name: props.role.name,
  permissions: props.role.permissions.map(p => p.id),
});

function submit() {
  form.put(`/tenant/roles/${props.role.id}`);
}
</script>
