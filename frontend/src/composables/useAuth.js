import { computed, reactive } from 'vue'
import request from '../http/Request'

const state = reactive({
  authenticated: false,
  user: {}
})

// Toujours renvoyer un objet : { champ: [messages] } pour un 422, sinon { message }
// (erreur 500, envoi d'email en échec, réseau coupé…)
const extractErrors = (e) =>
  e?.response?.data?.errors ?? {
    message: 'Une erreur est survenue, veuillez réessayer plus tard ou contacter un administrateur.',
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