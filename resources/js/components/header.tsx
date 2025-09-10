import clsx from 'clsx'
import AppButton from '@/components/ui/app-button'
import { router, usePage } from '@inertiajs/react'
import { PageProps } from '@/types/inertia'
import { apiLogout } from '@/api/auth'

const Header = () => {
    const { auth } = usePage<PageProps>().props

    const handleLogout = async () => {
        await apiLogout()
        router.get('/login')
    }

    return (
        <div className={clsx('w-full p-6 border-b flex justify-between items-center')}>
            <h3 className={clsx('font-bold text-xl')}>{import.meta.env.VITE_APP_NAME}</h3>
            <div className={clsx('flex gap-5 justify-end items-center')}>
                {auth.user && <p>{auth.user.email}</p>}
                <AppButton onClick={handleLogout}>Logout</AppButton>
            </div>
        </div>
    )
}

export default Header
