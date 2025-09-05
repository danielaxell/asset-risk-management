import axios from 'axios';

// Configure axios defaults
axios.defaults.baseURL = '/api';
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.headers.common['Content-Type'] = 'application/json';

// Add CSRF token
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
}

// Attach Bearer token automatically
axios.interceptors.request.use((config) => {
    const authToken = localStorage.getItem('auth_token');
    if (authToken) {
        config.headers = config.headers || {};
        (config.headers as any)['Authorization'] = `Bearer ${authToken}`;
    }
    return config;
});

// Add response interceptor for better error handling
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        console.error('API Error:', error);
        return Promise.reject(error);
    }
);

// API Service for Assets
export const assetAPI = {
    // Get all assets with optional filters
    getAll: (params?: any) => axios.get('/assets', { params }),
    
    // Get single asset
    getById: (id: number) => axios.get(`/assets/${id}`),
    
    // Create new asset
    create: (data: any) => axios.post('/assets', data),
    
    // Update asset
    update: (id: number, data: any) => axios.put(`/assets/${id}`, data),
    
    // Delete asset
    delete: (id: number) => axios.delete(`/assets/${id}`),
    
    // Get asset statistics
    getStatistics: () => axios.get('/assets/statistics'),
    
    // Get assets by category
    getByCategory: (category: string) => axios.get(`/assets/category/${category}`)
};

// API Service for Risks
export const riskAPI = {
    // Get all risks with optional filters
    getAll: (params?: any) => axios.get('/risks', { params }),
    
    // Get single risk
    getById: (id: number) => axios.get(`/risks/${id}`),
    
    // Create new risk
    create: (data: any) => axios.post('/risks', data),
    
    // Update risk
    update: (id: number, data: any) => axios.put(`/risks/${id}`, data),
    
    // Delete risk
    delete: (id: number) => axios.delete(`/risks/${id}`),
    
    // Get risk statistics
    getStatistics: () => axios.get('/risks/statistics'),
    
    // Get high priority risks
    getHighPriority: () => axios.get('/risks/high-priority'),
    
    // Get risks by asset
    getByAsset: (assetId: number) => axios.get(`/risks/asset/${assetId}`)
};

// API Service for Dashboard
export const dashboardAPI = {
    // Get dashboard data
    getData: () => axios.get('/dashboard'),
    
    // Get asset performance
    getAssetPerformance: () => axios.get('/dashboard/asset-performance'),
    
    // Get risk analysis
    getRiskAnalysis: () => axios.get('/dashboard/risk-analysis')
};

// API Service for Maintenance
export const maintenanceAPI = {
    // Get all maintenance records
    getAll: (params?: any) => axios.get('/maintenance', { params }),
    
    // Get single maintenance record
    getById: (id: number) => axios.get(`/maintenance/${id}`),
    
    // Create new maintenance record
    create: (data: any) => axios.post('/maintenance', data),
    
    // Update maintenance record
    update: (id: number, data: any) => axios.put(`/maintenance/${id}`, data),
    
    // Delete maintenance record
    delete: (id: number) => axios.delete(`/maintenance/${id}`),
    
    // Get maintenance statistics
    getStatistics: () => axios.get('/maintenance/statistics'),
    
    // Get upcoming maintenance
    getUpcoming: () => axios.get('/maintenance/upcoming'),
    
    // Get maintenance by asset
    getByAsset: (assetId: number) => axios.get(`/maintenance/asset/${assetId}`)
};

// Error handler
export const handleApiError = (error: any) => {
    console.error('API Error:', error);
    
    if (error.response) {
        // Server responded with error status
        const { status, data } = error.response;
        return {
            message: data.message || `Server error (${status})`,
            errors: data.errors || {},
            status
        };
    } else if (error.request) {
        // Request was made but no response received
        return {
            message: 'Network error - please check your connection',
            errors: {},
            status: 0
        };
    } else {
        // Something else happened
        return {
            message: error.message || 'An unexpected error occurred',
            errors: {},
            status: 0
        };
    }
};
