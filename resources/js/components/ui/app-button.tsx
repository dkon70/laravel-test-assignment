import { Button } from '@headlessui/react'
import clsx from 'clsx'
import React, { ReactNode } from 'react';


interface AppButtonProps {
    children: ReactNode
    type?: 'submit' | 'button' | 'reset'

    onClick?: (e: React.MouseEvent<HTMLButtonElement>) => void
}

const AppButton = ({ type, children, onClick }: AppButtonProps) => {
    return (
        <Button
            type={type || 'button'}
            onClick={onClick}
            className={clsx(
                'rounded-lg cursor-pointer',
                'px-4 py-2 text-sm font-medium',
                'bg-sky-600 hover:bg-sky-500 active:bg-sky-700',
                'text-white transition-colors duration-200'
            )}
        >
            {children}
        </Button>
    )
}

export default AppButton
