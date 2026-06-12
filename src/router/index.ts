import { createRouter, createWebHistory } from 'vue-router'

import Login from '../views/Login.vue'
import AjoutClient from '../views/AjoutClient.vue'
import ListeClients from '../views/ListeClients.vue'
import Bilan from '../views/Bilan.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    {
      path: '/',
      name: 'login',
      component: Login,
    },
    {
      path: '/ajout',
      name: 'ajout',
      component: AjoutClient,
      meta: { requiresAuth: true }
    },
    {
      path: '/liste',
      name: 'liste',
      component: ListeClients,
      meta: { requiresAuth: true }
    },
    {
      path: '/bilan',
      name: 'bilan',
      component: Bilan,
      meta: { requiresAuth: true }
    },
  ],
})

/* ================================
   PROTECTION DES ROUTES
================================ */
router.beforeEach((to, from, next) => {

  const isLoggedIn = localStorage.getItem("auth")

  if (to.meta.requiresAuth && !isLoggedIn) {
    next("/") // retour login
  } else {
    next()
  }

})

export default router
