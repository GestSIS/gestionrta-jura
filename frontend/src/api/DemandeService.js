import request from "../http/Request";

export default {
  getDemandes(limit = null, before = null, organisationId = null) {
    return request.api()
      .get('/api/v2/demandes',
        { params: { limit, before, organisation_id: organisationId } }
      );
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
  updateDemandeStatut(demande) {
    return request.api().put(`/api/v2/demandes/${demande.id}/statut`, demande);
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
  },
  validateSapeur(sapeurId, traite) {
    return request.api().put(`api/v2/sapeurs/${sapeurId}/traite`, { traite });
  }
} 