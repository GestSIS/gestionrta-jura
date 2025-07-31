import request from "../http/Request";

export default {
  getUsers() {
    return request.api().get('/api/v2/users');
  },
  createUser(user) {
    return request.api().post('/api/v2/users', user);
  },
  updateUser(user) {
    return request.api().put(`/api/v2/users/${user.id}`, user);
  },
  deleteUser(userId) {
    return request.api().delete(`api/v2/users/${userId}`);
  },
}