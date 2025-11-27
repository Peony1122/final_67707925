import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const routes = [

{
    path: '/employees',
    name: 'employees',
    component: () => import('../views/Employees.vue')
  },
{
    path: '/customer',
    name: 'customer',
    component: () => import('../views/Customer')
  },
{
    path: '/add_customer',
    name: 'add_customer',
    component: () => import('../views/Add_customer')
  },
  {
    path: '/add_employees',
    name: 'add_employees',
    component: () => import('../views/Add_employees')
  },





  
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

export default router
