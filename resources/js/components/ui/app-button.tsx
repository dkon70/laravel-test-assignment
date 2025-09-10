import { Button } from '@headlessui/react'
import clsx from 'clsx'
import React, { ReactNode } from 'react';


interface AppButtonProps {
    children: ReactNode
    type?: 'submit' | 'button' | 'reset'
    disabled?: boolean

    onClick?: (e: React.MouseEvent<HTMLButtonElement>) => void
}

const AppButton = ({ type, children, disabled, onClick }: AppButtonProps) => {
    return (
        <Button
            disabled={disabled}
            type={type || 'button'}
            onClick={onClick}
            className={clsx(
                'rounded-lg cursor-pointer',
                'px-4 py-2 text-sm font-medium',
                'bg-sky-600 hover:bg-sky-500 active:bg-sky-700',
                'text-white transition-colors duration-200',
                'disabled:bg-gray-400 disabled:cursor-default disabled:hover:bg-gray-400',
                'disabled:active:bg-gray-400',
            )}
        >
            {children}
        </Button>
    )
}

export default AppButton
