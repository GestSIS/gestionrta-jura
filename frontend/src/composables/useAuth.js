import { computed, reactive, ref } from 'vue'
import request from '../http/Request'

const state = reactive({
  authenticated: false,
  user: {}
})

export default function useAuth() {
  const authenticated = computed(() => state.authenticated)
  const user = computed(() => state.user)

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
    logout,
    attempt
  }
}