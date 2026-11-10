import request from "../http/Request";

export default {
  getAgriculteurs() {
    return request.api().get('/api/v2/agriculteurs');
  },
  getAgriculteur(agriculteurId) {
    return request.apiFileDownload().get(`/api/v2/agriculteurs/${agriculteurId}`);
  },
  createAgriculteur(agriculteur) {
    return request.api().post('/api/v2/agriculteurs', agriculteur);
  },
  updateAgriculteur(agriculteur) {
    return request.api().put('/api/v2/agriculteurs/' + agriculteur.id, agriculteur);
  },
  reorderAgriculteur(agriculteur) {
    return request.api().put('/api/v2/agriculteurs/' + agriculteur.id + '/tri', agriculteur);
  },
  renommerListe(communes, nouvellesCommunes) {
    return request.api().put('/api/v2/agriculteurs/listes', {
      communes,
      nouvelles_communes: nouvellesCommunes,
    });
  },
  deleteAgriculteur(agriculteurId) {
    return request.api().delete(`/api/v2/agriculteurs/${agriculteurId}`);
  },
}