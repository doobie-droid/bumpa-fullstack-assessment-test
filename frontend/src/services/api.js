import axios from 'axios';

const API_BASE_URL = 'http://localhost:8000/api';

// Configure axios defaults
axios.defaults.baseURL = API_BASE_URL;
axios.defaults.withCredentials = true;

// Add token to requests
axios.interceptors.request.use((config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

// Handle 401 responses
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            localStorage.removeItem('auth_token');
            window.location.reload();
        }
        return Promise.reject(error);
    }
);

class ApiService {
    async login(credentials) {
        const response = await axios.post('/login', credentials);
        return response.data;
    }

    async register(userData) {
        const response = await axios.post('/register', userData);
        return response.data;
    }

    async logout() {
        const response = await axios.post('/logout');
        return response.data;
    }

    async getUser() {
        const response = await axios.get('/me');
        return response.data;
    }

    async getUserAchievements(userId) {
        console.log("sdfasdf")
        const response = await axios.get(`/users/${userId}/achievements`);
        console.log(response.data)
        return response.data;
    }

    async simulatePurchase() {
        const response = await axios.post('/purchases');
        return response.data;
    }
}

export default new ApiService();