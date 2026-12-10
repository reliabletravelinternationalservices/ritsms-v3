import axios from 'axios'

const api = axios.create({
    baseURL: '/api/v1',
    headers: {
        Accept: 'application/json',
    },
    withCredentials: true,
    withXSRFToken: true,
})

export default api