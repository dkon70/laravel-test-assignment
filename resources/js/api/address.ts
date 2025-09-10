import { api } from '@/api/config'

export const saveAddress
    = (address: string) => api.post('/api/address', { address })

export const getAddresses
    = () => api.get('/api/address')

export const deleteAddress
    = (id: number) => api.delete(`/api/address/${id}`)
