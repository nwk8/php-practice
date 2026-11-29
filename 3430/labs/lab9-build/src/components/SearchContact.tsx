
import './styles/SearchContact.css';
import { useCallback, useEffect, useState } from 'react';
import SearchForm from './SearchForm';
import ContactGrid from './ContactGrid';
import type { Contact } from '../types/Contact';

export default function SearchContact() {
    const [contacts, setContacts] = useState<Contact[]>([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');

    const handleSearch = useCallback(async (name: string) => {
        setLoading(true);
        setError('');

        try {
            const url = new URL('./api/contacts', window.location.href);

            if (name.trim()) {
                url.searchParams.set('search', name.trim());
            }

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error(`API error: ${response.status}`);
            }

            const data: Contact[] = await response.json();
            setContacts(data);
        } catch (err) {
            setError(
                err instanceof Error
                    ? err.message
                    : 'Unable to load contacts.'
            );
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        void handleSearch('');
    }, [handleSearch]);

    return (
        <div className="SearchContact">
            <SearchForm onSearch={handleSearch} />

            <h2>Contact Entries</h2>

            {loading && <p>Loading contacts...</p>}

            {error && <p role="alert">{error}</p>}

            {!loading && !error && contacts.length === 0 && (
                <p>No contacts found.</p>
            )}

            {!error && <ContactGrid contacts={contacts} />}
        </div>
    );
}
