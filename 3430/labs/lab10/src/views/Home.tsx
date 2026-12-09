import { useEffect, useState } from 'react';
import MovieCard from '../components/MovieCard';
import type { MovieInfoShort } from '../types';

export default function Home() {
    const [movies, setMovies] = useState<MovieInfoShort[] | null>(null);

    useEffect(() => {
        fetch('data/movies.json')
            .then<MovieInfoShort[]>(res => res.json())
            .then(setMovies)
            .catch((err: unknown) => {
                setMovies(null);
                throw err; // Re-throw up to error boundary
            });
    }, []);

    return (
        <main className="Home">
            <h1>Movies</h1>
            <section className="card-grid">
                {movies ? (
                    movies.map(movie => <MovieCard key={movie.id} {...movie} />)
                ) : (
                    <p className="loading">Loading&hellip;</p>
                )}
            </section>
        </main>
    );
}
