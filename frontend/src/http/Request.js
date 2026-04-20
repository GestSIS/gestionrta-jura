
import { API_URL } from './Env.js';
import axios from 'axios';

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;

const request = {
  API_URL: API_URL,
  api() {
    const api = axios.create({
      baseURL: API_URL,
      headers: {
        'Access-Control-Allow-Origin': '*',
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
    });

    api.interceptors.response.use(
      (response) => response,
      async (error) => {
        if (error.response?.status === 419 || error.response?.status === 401) {
          const { default: useAuth } = await import('../composables/useAuth.js');
          useAuth().clearAuth();
          const { default: router } = await import('../router/index.js');
          router.push({ name: 'login' });
        }
        return Promise.reject(error);
      }
    );

    return api;
  },

  apiFileDownload(filename) {
    const api = axios.create({
      baseURL: API_URL,
      responseType: 'arraybuffer', //TODO: next fix this bug to be able to handle error message in json format
      headers: {
        'Access-Control-Allow-Origin': '*',
        'Content-Type': 'application/json',
        'Accept': 'application/pdf,application/vnd.ms-excel',
      },
    });

    api.interceptors.response.use(
      function (response) {
        let error = null;
        try {
          error =
            JSON.parse(
              String.fromCharCode.apply(null, new Uint8Array(response.data))
            ) ?? null;
        } catch (e) {
          error = null;
        }
        if (error?.error) {
          throw error.error;
        }
        return response;
      },
      async function (error) {
        if (error.response?.status === 419 || error.response?.status === 401) {
          const { default: useAuth } = await import('../composables/useAuth.js');
          useAuth().clearAuth();
          const { default: router } = await import('../router/index.js');
          router.push({ name: 'login' });
          return Promise.reject(error);
        }
        const decoder = new TextDecoder('utf-8');
        const res = decoder.decode(error.response.data);
        throw JSON.parse(res)?.data;
      }
    );

    if (filename) {
      api.interceptors.response.use((response) => {
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        // link.target = '_blank' // If we want to open it in another tab
        link.setAttribute('download', filename);
        // link.setAttribute('download', response.headers["content-disposition"].split("filename=")[1])
        link.click();
        window.URL.revokeObjectURL(url);
        return response.data;
      });
    }

    return api;
  },
};

export default request;
