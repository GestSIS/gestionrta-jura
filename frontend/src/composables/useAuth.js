import { computed, reactive, ref } from 'vue'
import request from '../http/Request'

const state = reactive({
  authenticated: false,
  user: {}
})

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
      return Promise.reject(e.response.data.errors)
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
      return Promise.reject(e.response.data.errors)
    }
  }

  const resetPassword = async (credentials) => {
    await request.api().get('/sanctum/csrf-cookie')
    try {
      let response = await request.api().post('/reset-password', credentials)
      attempt();
      return response;
    } catch (e) {
      return Promise.reject(e.response.data.errors)
    }
  }

  const requestResetPasswordLink = async (email) => {
    await request.api().get('/sanctum/csrf-cookie')

    try {
      let response = await request.api().post('/forgot-password', { email })
      return response;
    } catch (e) {
      return Promise.reject(e.response.data.errors)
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