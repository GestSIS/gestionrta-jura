
import { API_URL } from './Env.js';
import axios from 'axios';

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;

const request = {
  API_URL: API_URL,
  api() {
    console.log("API_URL value :", API_URL)
    const api = axios.create({
      baseURL: API_URL,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'Access-Control-Allow-Origin': '*',
      },
    });

    return api;
  },
};

export default request;
