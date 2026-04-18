<template>
  <div>
    <nav style="padding: 16px; background: #1e3a5f; display: flex; gap: 16px;">
      <router-link to="/" style="color: white; text-decoration: none;">
        📋 Tareas
      </router-link>
      <router-link to="/tasks/new" style="color: white; text-decoration: none;">
        ➕ Nueva Tarea
      </router-link>
    </nav>
    <main style="padding: 24px;">
      <router-view />
    </main>
  </div>
</template>