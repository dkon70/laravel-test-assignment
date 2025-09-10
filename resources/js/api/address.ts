import { api } from '@/api/config'

export const saveAddress = (address: string) => api.post('/api/address', { address })

export const getAddresses = () => api.get('/api/address')
