import { api } from '@/api/config'

export const getDadataSuggestions = ({ address }: { address: string }) => api.post('/api/dadata/suggestions', { address })
