import { computed, reactive } from 'vue'
import request from '../http/Request'
import * as Sentry from '@sentry/vue'

const state = reactive({
  authenticated: false,
  user: {}
})

// Toujours renvoyer un objet : { champ: [messages] } pour un 422, sinon { message }
// (erreur 500, envoi d'email en échec, réseau coupé, requête bloquée par un proxy…)
const extractErrors = (e) => {
  if (e?.response?.data?.errors) {
    return e.response.data.errors
  }

  // Erreur inattendue : la remonter à Bugsink avec le détail de la réponse
  Sentry.captureException(e, {
    extra: {
      url: e?.config?.url,
      status: e?.response?.status,
      response: e?.response?.data,
      code: e?.code,
    },
  })

  const reference = e?.response?.status ? `code ${e.response.status}` : `réseau : ${e?.code ?? 'inconnu'}`
  return {
    message: `Une erreur est survenue (${reference}), veuillez réessayer plus tard ou contacter un administrateur.`,
  }
}

export default function useAuth() {
  const authenticated = computed(() => state.authenticated)
  const user = computed(() => state.user)
  const isAdmin = computed(() => state.user.admin)

  const setAuthenticated = (authenticated) => {
    state.authenticated = authenticated
  }

  const setUser = (user) => {
    state.user = user
  }

  const login = async (credentials) => {
    await request.api().get('/sanctum/csrf-cookie')

    try {
      await request.api().post('/login', credentials)
      return attempt()
    } catch (e) {
      return Promise.reject(extractErrors(e))
    }
  }

  const changePassword = async (credentials) => {
    try {
      await request.api().put('/user/password', credentials)
      await request.api().post('/login', {
        username: state.user.email,
        password: credentials.password
      });
      return attempt();
    } catch (e) {
      return Promise.reject(extractErrors(e))
    }
  }

  const resetPassword = async (credentials) => {
    try {
      await request.api().get('/sanctum/csrf-cookie')
      return await request.api().post('/reset-password', credentials)
    } catch (e) {
      return Promise.reject(extractErrors(e))
    }
  }

  const requestResetPasswordLink = async (email) => {
    try {
      await request.api().get('/sanctum/csrf-cookie')
      return await request.api().post('/forgot-password', { email })
    } catch (e) {
      return Promise.reject(extractErrors(e))
    }
  }

  const clearAuth = () => {
    setAuthenticated(false)
    setUser({})
  }

  const logout = async () => {
    setAuthenticated(false)
    await request.api().post('/logout')
  }


  const attempt = async () => {
    try {
      let response = await request.api().get('/api/v2/user')

      setAuthenticated(true)
      setUser(response.data)

      return response
    } catch (e) {
      setAuthenticated(false)
      setUser({})
    }
  }
  return {
    authenticated,
    user,
    login,
    changePassword,
    resetPassword,
    requestResetPasswordLink,
    logout,
    clearAuth,
    attempt,
    isAdmin
  }
}