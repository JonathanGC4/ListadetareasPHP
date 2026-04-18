<template>
  <div>
    <h1>Lista de Tareas</h1>

    <div v-if="loading">Cargando...</div>

    <div v-else>
      <div
        v-for="task in tasks"
        :key="task.id"
        style="border: 1px solid #ccc; padding: 16px; margin-bottom: 12px; border-radius: 8px;"
      >
        <h3>{{ task.title }}</h3>
        <p>{{ task.description }}</p>
        <span>Estado: <strong>{{ task.status }}</strong></span>
        <br />
        <small>Usuario: {{ task.user?.name }}</small>

        <div style="margin-top: 12px; display: flex; gap: 8px;">
          <router-link :to="`/tasks/${task.id}`">
            <button>✏️ Editar</button>
          </router-link>
          <button @click="deleteTask(task.id)" style="color: red;">
            🗑️ Eliminar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'TaskList',

  data() {
    return {
      tasks: [],
      loading: true
    }
  },

  async mounted() {
    await this.fetchTasks()
  },

  methods: {
    async fetchTasks() {
      try {
        const response = await api.get('/tasks')
        this.tasks = response.data.data
      } catch (error) {
        console.error('Error al cargar tareas:', error)
      } finally {
        this.loading = false
      }
    },

    async deleteTask(id) {
      if (!confirm('¿Seguro que deseas eliminar esta tarea?')) return

      try {
        await api.delete(`/tasks/${id}`)
        // Remueve la tarea del array sin recargar
        this.tasks = this.tasks.filter(task => task.id !== id)
      } catch (error) {
        console.error('Error al eliminar:', error)
      }
    }
  }
}
</script>