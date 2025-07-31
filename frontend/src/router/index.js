import { createRouter, createWebHashHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import useAuth from '../composables/useAuth';

const router = createRouter({
  history: createWebHashHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '',
      name: 'login',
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

const { authenticated } = useAuth();

router.beforeEach((to, from, next) => {
  const isPublic = to.matched.some((record) => record.meta.public);
  const onlyWhenLoggedOut = to.matched.some(
    (record) => record.meta.onlyWhenLoggedOut
  );

  if (!isPublic && !authenticated.value) {
    console.log("Redirect to login page")
    return next({
      name: 'login',
      query: { redirect: to.fullPath }, // Store the full path to redirect the user to after login
    });
  }
  console.log(authenticated)
  // Do not allow user to visit login page or register page if they are logged in
  if (authenticated.value && onlyWhenLoggedOut) {
    console.log("Redirect to dashboard")
    return next({
      name: 'dashboard',
    });
  }

  next();
});

export default router
