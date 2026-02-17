import request from "../http/Request";

export default {
  getFichiers() {
    return request.api().get('/api/v2/fichiers');
  },
  getFichier(fichierId) {
    return request.apiFileDownload().get(`/api/v2/fichiers/${fichierId}`);
  },
  uploadFichiers(fichiers) {
    let formData = new FormData();
    fichiers.forEach((f, x) => {
      if (f.fichierId) {
        formData.append('id[' + (x + 1) + ']', f.fichierId);
      }
      formData.append('file[' + (x + 1) + ']', f.file);
      if (f.organisation_id) {
        formData.append('organisation_id[' + (x + 1) + ']', f.organisation_id);
      }
    });

    return request.api().put('/api/v2/fichiers', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
  },
  createFichier({ fichier, organisation_id }) {
    const formData = new FormData();
    formData.append('fichier', fichier);
    formData.append('organisation_id', organisation_id ?? '');
    return request.api().post('/api/v2/fichiers', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
  },
  updateFichier({ id, fichier, organisation_id }) {
    const formData = new FormData();
    formData.append('fichier', fichier);
    formData.append('organisation_id', organisation_id ?? '');
    return request.api().post('/api/v2/fichiers/' + id, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
  },
  deleteFichier(fichierId) {
    return request.api().delete(`api/v2/fichiers/${fichierId}`);
  },
  downloadFichier(fichierId, filename) {
    return request.apiFileDownload(filename).get(`/api/v2/fichiers/${fichierId}`);
  },
}