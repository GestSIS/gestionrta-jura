import request from "../http/Request";

export default {
  getOrganisations() {
    return request.api().get('/api/v2/organisations');
  },
  getOrganisation(organisationId) {
    return request.api().get(`/api/v2/organisations/${organisationId}`);
  },
  getReference(organisationId) {
    return request.api().get(`/api/v2/organisations/${organisationId}/reference`);
  },
  getAgriculteurs(organisationId) {
    return request.api().get(`/api/v2/organisations/${organisationId}/agriculteurs`);
  },
  getReferenceAgriculteurs(organisationId) {
    return request.api().get(`/api/v2/organisations/${organisationId}/reference-agriculteurs`);
  },
  getDemandes(organisationId) {
    return request.api().get(`/api/v2/organisations/${organisationId}/demandes`);
  },
  getLatestDemande(organisationId) {
    return request.api().get(`/api/v2/organisations/${organisationId}/latest-demande`);
  },
  createOrganisation(organisation) {
    return request.api().post('/api/v2/organisations', organisation);
  },
  updateOrganisation(organisation) {
    return request.api().put(`/api/v2/organisations/${organisation.id}`, organisation);
  },
  deleteOrganisation(organisationId) {
    return request.api().delete(`api/v2/organisations/${organisationId}`);
  },
}