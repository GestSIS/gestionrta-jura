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
      path: '/reset-mdp',
      name: 'reset-password',
      meta: { layout: 'empty', public: true, onlyWhenLoggedOut: true },
      component: () => import('../views/ResetPasswordView.vue'),
    },
    {
      path: '/mdp-oublie',
      name: 'forgotten-password',
      meta: { layout: 'empty', public: true, onlyWhenLoggedOut: true },
      component: () => import('../views/ForgottenPasswordView.vue'),
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('../views/DashboardView.vue'),
      meta: { admin: true },
    },
    {
      path: '/dashboard/:organisationId',
      props: true,
      component: () => import('../views/DashboardOrganisationView.vue'),
      meta: { admin: true },
      children: [
        {
          path: '',
          meta: { admin: true },
          component: () => import('../components/dashboard/TabSapeurs.vue'),
          children: [
            {
              path: '',
              name: 'dashboard-sapeurs',
              meta: { admin: true },
              props: true,
              component: () => import('../components/dashboard/SapeurModifications.vue'),
            },
            {
              path: 'historique',
              name: 'dashboard-sapeurs-historique',
              meta: { admin: true },
              props: true,
              component: () => import('../components/dashboard/SapeurHistorique.vue'),
            },
            {
              path: 'reference',
              name: 'dashboard-sapeurs-reference',
              meta: { admin: true },
              props: true,
              component: () => import('../components/dashboard/SapeurReference.vue'),
            },
          ],
        },
        {
          path: 'agriculteurs',
          meta: { admin: true },
          props: true,
          component: () => import('../components/dashboard/TabAgriculteurs.vue'),
          children: [
            {
              path: '',
              name: 'dashboard-agriculteurs',
              meta: { admin: true },
              props: true,
              component: () => import('../components/dashboard/AgriculteurModification.vue'),
            },
            {
              path: 'reference',
              name: 'dashboard-agriculteurs-reference',
              meta: { admin: true },
              props: true,
              component: () => import('../components/dashboard/AgriculteurReference.vue'),
            },
          ],
        },
      ],
    },
    {
      path: '/document-commandement',
      name: 'reference',
      component: () => import('../views/ReferenceView.vue'),
    },
    {
      path: '/about',
      name: 'about',
      component: () => import('../views/AboutView.vue'),
    },
    {
      path: '/fichiers',
      name: 'fichiers',
      component: () => import('../views/FichiersView.vue')
    },
    {
      path: '/agriculteurs',
      name: 'agriculteurs',
      component: () => import('../views/AgriculteursView.vue'),
    },
    {
      path: '/demandes',
      name: 'demandes',
      component: () => import('../views/DemandesView.vue'),
    },
    {
      path: '/demandes/:id',
      name: 'demande',
      props: true,
      component: () => import('../views/DemandeView.vue'),
    },
    {
      path: '/organisations',
      name: 'organisations',
      component: () => import('../views/OrganisationsView.vue')
    },
    {
      path: '/utilisateurs',
      name: 'utilisateurs',
      component: () => import('../views/UtilisateursView.vue')
    },
    {
      path: '/utilisateur',
      name: 'utilisateur',
      component: () => import('../views/UserParamView.vue')
    },
    {
      path: '/contact',
      name: 'contact',
      component: () => import('../views/ContactView.vue')
    },
    {
      path: '/:pathMatch(.*)*',
      name: '404',
      component: () => import('../views/404View.vue')
    }
  ],
})

const { authenticated, isAdmin } = useAuth();

router.beforeEach(async (to, from) => {
  const isPublic = to.matched.some((record) => record.meta.public);
  const admin = to.matched.some((record) => record.meta.admin);
  const onlyWhenLoggedOut = to.matched.some(
    (record) => record.meta.onlyWhenLoggedOut
  );

  if (!isPublic && !authenticated.value) {
    return {
      name: 'login',
      query: { redirect: to.fullPath }, // Store the full path to redirect the user to after login
    };
  }

  // Do not allow user to visit login page or register page if they are logged in
  if (authenticated.value && onlyWhenLoggedOut) {
    return {
      name: isAdmin.value ? 'dashboard' : 'demandes',
    };
  }

  if (authenticated.value && admin && !isAdmin.value) {
    return {
      name: 'demandes',
    };
  }
});

export default router
