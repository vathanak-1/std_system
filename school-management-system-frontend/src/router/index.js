import { createRouter, createWebHistory } from 'vue-router'
import StudentsView from '../views/StudentsView.vue'
import DashboardView from '../views/DashboardView.vue'
import TeachersView from '../views/TeachersView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
  {
    path: '/',
    component: DashboardView
  },
  {
    path: '/students',
    component: StudentsView
  },
  {
  path: '/teachers',
  component: TeachersView
  }
]
})

export default router
