import request from "../http/Request";

export default {
  getDemandes() {
    return request.api().get('/api/v2/demandes');
  },
  getDemande(demandeId) {
    return request.api().get(`/api/v2/demandes/${demandeId}`);
  },
  createDemande(demande) {
    return request.api().post('/api/v2/demandes', demande);
  },
  updateDemande(demande) {
    return request.api().put(`/api/v2/demandes/${demande.id}`, demande);
  },
  deleteDemande(demandeId) {
    return request.api().delete(`api/v2/demandes/${demandeId}`);
  },
  addSapeur(demandeId, sapeur) {
    return request.api().post(`api/v2/demandes/${demandeId}/sapeurs`, sapeur);
  },
  updateSapeur(demandeId, sapeur) {
    return request.api().put(`api/v2/demandes/${demandeId}/sapeurs/${sapeur.id}`, sapeur);
  },
  removeSapeur(demandeId, sapeurId) {
    return request.api().delete(`api/v2/demandes/${demandeId}/sapeurs/${sapeurId}`);
  }
}