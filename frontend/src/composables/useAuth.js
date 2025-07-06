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
    await request.auth().get('/sanctum/csrf-cookie')

    try {
      await request.auth().post('/login', credentials)
      return attempt() // We'll fill this in later!
    } catch (e) {
      return Promise.reject(e.response.data.errors)
    }
  }

  const attempt = async () => {
    try {
      let response = await request.api().get('/api/user')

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
    attempt
  }
}