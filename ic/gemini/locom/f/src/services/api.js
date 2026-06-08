import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8001/api',
});

// Interceptor para injetar dinamicamente o Token JWT do localStorage em todas as requisições
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

export default api;