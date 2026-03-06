import request from "../http/Request";

export default {
  getReferences() {
    return request.api().get('/api/v2/references-agriculteurs');
  },
  uploadReference(file) {
    const formData = new FormData();
    formData.append('file', file);
    return request.api().post('/api/v2/references-agriculteurs', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      }
    });
  },
}