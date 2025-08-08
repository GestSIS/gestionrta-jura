import request from "../http/Request";

export default {
  getDemandes() {
    return request.api().get('/api/v2/demandes');
  },
  getDemande(demandeId) {
    return request.api().get(`/api/v2/demandes/${demandeId}`);
  },
  createOrganisation(demande) {
    return request.api().post('/api/v2/demandes', demande);
  },
  updateOrganisation(demande) {
    return request.api().put(`/api/v2/demandes/${demande.id}`, demande);
  },
  deleteOrganisation(demandeId) {
    return request.api().delete(`api/v2/demandes/${demandeId}`);
  },
}