import AppButton from '@/components/ui/app-button'

interface AddressCardProps {
    address: string
}

const AddressCard = ({ address }: AddressCardProps) => {
    return (
        <div className="p-5 w-xs border rounded-lg flex items-center justify-between">
            <p>{address}</p>
            <div className="max-w-1/4 flex justify-end w-full">
                <AppButton>💾</AppButton>
            </div>
        </div>
    )
}

export default AddressCard
