<template>
  <div style="max-width: 500px;">
    <h1>{{ isEditing ? 'Editar Tarea' : 'Nueva Tarea' }}</h1>

    <div v-if="errors.length" style="color: red; margin-bottom: 16px;">
      <p v-for="error in errors" :key="error">{{ error }}</p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 12px;">
      <input
        v-model="form.title"
        placeholder="Título de la tarea"
        style="padding: 8px; font-size: 16px;"
      />

      <textarea
        v-model="form.description"
        placeholder="Descripción (opcional)"
        style="padding: 8px; font-size: 16px; height: 100px;"
      />

      <select v-model="form.status" style="padding: 8px; font-size: 16px;">
        <option value="pending">Pendiente</option>
        <option value="in_progress">En progreso</option>
        <option value="completed">Completada</option>
      </select>

      <button
        @click="submitForm"
        style="padding: 10px; background: #1e3a5f; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px;"
      >
        {{ isEditing ? 'Actualizar' : 'Crear Tarea' }}
      </button>

      <router-link to="/">← Volver a la lista</router-link>
    </div>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'TaskForm',

  data() {
    return {
      form: {
        title: '',
        description: '',
        status: 'pending',
        user_id: 1  // Hardcoded por ahora, en un app real vendría del login
      },
      errors: [],
      isEditing: false
    }
  },

  async mounted() {
    // Si hay un ID en la URL, estamos editando
    if (this.$route.params.id) {
      this.isEditing = true
      await this.loadTask(this.$route.params.id)
    }
  },

  methods: {
    async loadTask(id) {
      try {
        const response = await api.get(`/tasks/${id}`)
        this.form = {
          title:       response.data.data.title,
          description: response.data.data.description,
          status:      response.data.data.status,
          user_id:     response.data.data.user_id
        }
      } catch (error) {
        console.error('Error al cargar tarea:', error)
      }
    },

    validateForm() {
      this.errors = []
      if (!this.form.title.trim()) {
        this.errors.push('El título es obligatorio')
      }
      return this.errors.length === 0
    },

    async submitForm() {
      if (!this.validateForm()) return

      try {
        if (this.isEditing) {
          await api.put(`/tasks/${this.$route.params.id}`, this.form)
        } else {
          await api.post('/tasks', this.form)
        }
        this.$router.push('/')
      } catch (error) {
        if (error.response?.status === 422) {
          // Errores de validación de Laravel
          const laravelErrors = error.response.data.errors
          this.errors = Object.values(laravelErrors).flat()
        } else {
          console.error('Error al guardar:', error)
        }
      }
    }
  }
}
</script>