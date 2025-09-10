import { api } from '@/api/config'

export const saveAddress
    = (address: string) => api.post('/api/user/addresses', { address })

export const getAddresses
    = () => api.get('/api/user/addresses')

export const deleteAddress
    = (id: number) => api.delete(`/api/user/addresses/${id}`)
