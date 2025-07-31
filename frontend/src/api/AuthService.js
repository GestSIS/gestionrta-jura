import request from "../http/Request";

export default {
  login(form) {
    return request.api().get('/api/v2/organisations');
  },
  changePassword(organisation) {
    return request.api().post('/api/v2/organisations', organisation);
  },
  updateOrganisation(organisation) {
    return request.api().put(`/api/v2/organisations/${organisation.id}`, organisation);
  },
  deleteOrganisation(organisationId) {
    return request.api().delete(`api/v2/organisations/${organisationId}`);
  },
}