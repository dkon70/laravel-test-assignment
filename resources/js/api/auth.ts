import { api } from '@/api/config'
import { UserAuthCredentials } from '@/types/requests'

export const apiLogin = async (credentials: UserAuthCredentials) => api.post('/api/login', credentials)

export const apiLogout = async () => api.post('/api/logout')
