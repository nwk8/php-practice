import { useEffect, useState } from 'react';
import PersonCard from '../components/PersonCard';
import type { PersonInfoShort } from '../types';

export default function Directors() {
    const [directors, setDirectors] = useState<PersonInfoShort[] | null>(null);

    useEffect(() => {
        fetch('data/directors.json')
            .then<PersonInfoShort[]>(res => res.json())
            .then(setDirectors)
            .catch((err: unknown) => {
                setDirectors(null);
                throw err; // Re-throw up to error boundary
            });
    }, []);

    return (
        <main className="Directors">
            <h1>Directors</h1>
            <section className="card-grid">
                {directors ? (
                    directors.map(director => <PersonCard key={director.id} {...director} />)
                ) : (
                    <p className="loading">Loading&hellip;</p>
                )}
            </section>
        </main>
    );
}
