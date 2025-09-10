import AppButton from '@/components/ui/app-button'
import React from 'react';

interface AddressCardProps {
    address: string
    buttonLabel: string
    buttonDisabled?: boolean

    onButtonClick?: (e: React.MouseEvent<HTMLButtonElement>) => void
}

const AddressCard = ({
    address, buttonLabel, buttonDisabled, onButtonClick,
}: AddressCardProps) => {
    return (
        <div className="p-5 w-xs border rounded-lg flex items-center justify-between">
            <p>{address}</p>
            <div className="max-w-1/4 flex justify-end w-full">
                <AppButton
                    disabled={buttonDisabled}
                    onClick={onButtonClick}>
                    {buttonLabel}
                </AppButton>
            </div>
        </div>
    )
}

export default AddressCard
