import request from "../http/Request";

export default {
  getReferences() {
    return request.api().get('/api/v2/references');
  },
  getReference(referenceId) {
    return request.api().get(`/api/v2/references/${referenceId}`);
  },
  getReference(referenceId) {
    return request.api().get(`/api/v2/references/${referenceId}`);
  },
  uploadReference(file) {
    const formData = new FormData();
    formData.append('file', file);
    return request.api().post('/api/v2/references', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      }
    });
  },
}