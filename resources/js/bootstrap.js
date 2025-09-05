import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true;
window.axios.defaults.baseURL = 'http://localhost:8000';

axios.get('/sanctum/csrf-cookie').then(response => {
    // CSRF token has been set in a cookie
    // Now you can proceed with your login or other authenticated requests
}).catch(error => {
    console.error('Failed to get CSRF cookie:', error);
});
