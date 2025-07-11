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
      return attempt()
    } catch (e) {
      return Promise.reject(e.response.data.errors)
    }
  }

  const logout = async () => {
    setAuthenticated(false)
  }

  const attempt = async () => {
    try {
      let response = await request.auth().get('/api/v2/user')
      console.log("response")
      console.log(response)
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