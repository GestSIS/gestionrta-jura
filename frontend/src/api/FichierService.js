import request from "../http/Request";

export default {
  getFichiers() {
    return request.api().get('/api/v2/fichiers');
  },
  getFichier(fichierId) {
    return request.api().get(`/api/v2/fichiers/${fichierId}`);
  },
  createFichier({ fichier, organisation_id }) {
    const formData = new FormData();
    formData.append('fichier', fichier);
    formData.append('organisation_id', organisation_id ?? '');
    return request.api().post('/api/v2/fichiers', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
  },
  downloadFichier(fichierId) {
    return request.api().get(`/api/v2/fichiers/${fichierId}`);
  },
  updateFichier({ id, fichier, organisation_id }) {
    const formData = new FormData();
    formData.append('fichier', fichier);
    formData.append('organisation_id', organisation_id ?? '');
    return request.api().put('/api/v2/fichiers/' + id, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
  },
  deleteFichier(fichierId) {
    return request.api().delete(`api/v2/fichiers/${fichierId}`);
  },
}