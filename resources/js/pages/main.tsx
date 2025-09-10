import React, { useEffect, useMemo, useState } from 'react'
import Header from '@/components/header'
import AppInput from '@/components/ui/app-input'
import { getDadataSuggestions } from '@/api/dadata'
import { debounce } from 'lodash'
import { AddressResponse, DaDataSuggestions } from '@/types/responses'
import AddressCard from '@/components/address-card'
import { getAddresses, saveAddress } from '@/api/address'


const Main = () => {
    const [address, setAddress] = useState('')
    const [suggestions, setSuggestions] = useState<DaDataSuggestions[]>([])
    const [userAddresses, setUserAddresses] = useState<string[]>([])

    useEffect(() => {
        getAddresses().then((res) => {
            const addresses: AddressResponse[] = res.data.addresses
            setUserAddresses(Array.from(addresses.map((el) => el.address)))
        })
    }, [])

    const debouncedFetch = useMemo(
        () =>
            debounce((value: string) => {
                getDadataSuggestions({ address: value })
                    .then(res => {
                        setSuggestions(res.data.suggestions)
                    })
                    .catch(() => {
                        setSuggestions([])
                    })
            }, 500),
        []
    )

    const handleAddressChange = (e: React.ChangeEvent<HTMLInputElement>)=> {
        const value = e.target.value
        setAddress(value)
        debouncedFetch(value)
    }

    const handleSaveAddress = async (address: string) => {
        if (!userAddresses.includes(address)) {
            await saveAddress(address)
            setUserAddresses((prev) => {
                return [...prev, address]
            })
        }
    }

    return (
        <div className="flex flex-col h-screen">
            <Header />
            <main className="flex flex-1 gap-5 p-6 px-4">
                <section className="flex flex-1 flex-col">
                    <div className="flex-1 self-center max-h-1/6">
                        <div className="w-xs">
                            <AppInput label="Address" value={address} onChange={handleAddressChange} />
                        </div>
                    </div>
                    <div className="self-center flex flex-col gap-5 overflow-auto px-6 max-h-[600px]">
                        {suggestions?.length > 0 && suggestions.map((suggestion) => (
                            <AddressCard
                                buttonLabel="💾"
                                buttonDisabled={userAddresses.includes(suggestion.value)}
                                onButtonClick={() => handleSaveAddress(suggestion.value)}
                                key={suggestion.value}
                                address={suggestion.value}
                            />
                        ))}
                    </div>
                </section>
                <aside className="w-1/3 h-full border-l px-6">
                    <p>My addresses</p>
                    <section className="h-full overflow-auto flex flex-col gap-3 pt-6 max-h-[600px]">
                        {userAddresses.length > 0 && userAddresses.map((userAddress) => (
                            <AddressCard
                                buttonLabel="❌"
                                onButtonClick={console.log}
                                key={userAddress}
                                address={userAddress}
                            />
                        ))}
                    </section>
                </aside>
            </main>
        </div>
    )
}

export default Main
