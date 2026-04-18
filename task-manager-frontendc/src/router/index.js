import { createRouter, createWebHistory } from 'vue-router'
import TaskList from '../views/TaskList.vue'
import TaskForm from '../views/TaskForm.vue'

const routes = [
  { path: '/',          component: TaskList },
  { path: '/tasks/new', component: TaskForm },
  { path: '/tasks/:id', component: TaskForm }
]

export default createRouter({
  history: createWebHistory(),
  routes
})
