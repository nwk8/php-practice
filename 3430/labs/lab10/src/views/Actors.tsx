import { useEffect, useState } from 'react';
import PersonCard from '../components/PersonCard';
import type { PersonInfoShort } from '../types';

export default function Actors() {
    const [actors, setActors] = useState<PersonInfoShort[] | null>(null);

    useEffect(() => {
        fetch('data/actors.json')
            .then<PersonInfoShort[]>(res => res.json())
            .then(setActors)
            .catch((err: unknown) => {
                setActors(null);
                throw err; // Re-throw up to error boundary
            });
    }, []);

    return (
        <main className="Actors">
            <h1>Actors</h1>
            <section className="card-grid">
                {actors ? (
                    actors.map(actor => <PersonCard key={actor.id} {...actor} />)
                ) : (
                    <p className="loading">Loading&hellip;</p>
                )}
            </section>
        </main>
    );
}
