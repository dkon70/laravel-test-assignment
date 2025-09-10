import { Field, Input, Label } from '@headlessui/react'
import clsx from 'clsx'
import React from 'react'


interface AppInputProps {
    label: string
    value: string
    type?: 'text' | 'password'

    onChange: (e: React.ChangeEvent<HTMLInputElement>) => void
}

const AppInput = ({ label, value, type, onChange }: AppInputProps) => {
    return (
        <Field>
            <Label className="text-sm/6 font-medium text-gray-900 dark:text-white">{label}</Label>
            <Input
                type={type || 'text'}
                value={value}
                onChange={onChange}
                className={clsx(
                    'mt-3 block w-full rounded-lg border',
                    'px-3 py-1.5 text-sm/6',
                    'bg-white dark:bg-white/5',
                    'text-gray-900 dark:text-white',
                    'border-gray-300 dark:border-none',
                    'focus:outline-2 focus:-outline-offset-2',
                    'focus:outline-blue-500 dark:focus:outline-white/25',
                    'placeholder:text-gray-400 dark:placeholder:text-white/50'
                )}
            />
        </Field>
    )
}

export default AppInput
