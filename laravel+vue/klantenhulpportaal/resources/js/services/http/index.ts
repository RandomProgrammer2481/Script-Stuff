import axios from 'axios';
import { destroyErrors, destroyMessage, setErrorBag, setMessage } from '../error';

const http = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json'
    }
});

http.defaults.withCredentials = true;
http.defaults.withXSRFToken = true;

export const getRequest = (endpoint: string, params?: Record<string, unknown>) => http.get(endpoint, { params });
export const postRequest = (endpoint: string, data: any) => http.post(endpoint, data);
export const putRequest = (endpoint: string, data: any) => http.put(endpoint, data);
export const patchRequest = (endpoint: string, data: any) => http.patch(endpoint, data);
export const deleteRequest = (endpoint: string) => http.delete(endpoint);

http.interceptors.request.use(
    config => {
        destroyErrors(); 
        destroyMessage(); 
        return config;
    },
    error => Promise.reject(error)
);

http.interceptors.response.use(
    response => response,
    error => {
        if (error.response && error.response.status === 422) {
            setErrorBag(error.response.data.errors); 
            setMessage(error.response.data.message); 
        }
        return Promise.reject(error);
    }
);