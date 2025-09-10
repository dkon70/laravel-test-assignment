import axios from 'axios'

export const api = axios.create({
    headers: {
        'Accept': 'application/json',
    },
    withCredentials: true,
    withXSRFToken: true,
})

api.interceptors.request.use(async (config) => {
    await axios.get('/sanctum/csrf-cookie', { withCredentials: true })

    return config
}, (error) => {
    return Promise.reject(error)
})
