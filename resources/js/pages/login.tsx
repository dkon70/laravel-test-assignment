import AppInput from '@/components/ui/app-input'
import { FormEvent, useState } from 'react'
import { apiLogin } from '@/api/auth'
import { router } from '@inertiajs/react'
import AppButton from '@/components/ui/app-button'


const Login = () => {
    const [email, setEmail] = useState('')
    const [password, setPassword] = useState('')

    const handleFormSubmit = async (e: FormEvent<HTMLFormElement>) => {
        e.preventDefault()
        await apiLogin({ email, password })
        router.get('/')
    }

    return (
        <form
            onSubmit={handleFormSubmit}
            method="post"
            className="w-full max-w-md h-screen px-4 m-auto flex flex-col justify-center gap-5"
        >
            <AppInput
                label="Email"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
            />
            <AppInput
                label="Password"
                type="password"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
            />
            <AppButton type="submit">Login/Register</AppButton>
        </form>
    )
}

export default Login
