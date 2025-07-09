import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
      meta: { layout: 'empty', public: true, onlyWhenLoggedOut: true },
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('../views/DashboardView.vue'),
      meta: { public: true },
    },
    {
      path: '/about',
      name: 'about',
      component: () => import('../views/AboutView.vue'),
    },
    {
      paht: '/fichiers',
      name: 'fichiers',
      component: () => import('../views/FichiersView.vue')
    },
    {
      paht: '/transferts',
      name: 'transferts',
      component: () => import('../views/TransfertsView.vue')
    },
    {
      paht: '/organisations',
      name: 'organisations',
      component: () => import('../views/OrganisationsView.vue')
    },
    {
      paht: '/utilisateurs',
      name: 'utilisateurs',
      component: () => import('../views/UtilisateursView.vue')
    },
    {
      paht: '/contact',
      name: 'contact',
      component: () => import('../views/ContactView.vue')
    },
  ],
})

export default router
