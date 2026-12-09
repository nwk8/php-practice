
import '../styles/views/Movie.css';
import { useLoaderData, useParams } from 'react-router';
import { Link } from 'react-router';
import type { movieLoader } from '../router/loaders';
import StarRating from '../components/StarRating';

export default function Movie() {
    const movie = useLoaderData<typeof movieLoader>();
    const { id } = useParams();

    const formatMoney = (amount: number) =>
        new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            maximumFractionDigits: 0,
        }).format(amount);

    return (
        <main className="Movie">
            <img
                className="poster"
                src={`/img/movies/${id}.webp`}
                width="800"
                height="1185"
                alt={`${movie.title} poster`}
            />

            <div>
                <hgroup className="title">
                    <h1>{movie.title}</h1>
                    <p>
                        {movie.genres.join(', ')} &middot; {movie.year}
                    </p>
                </hgroup>

                <StarRating score={movie.reviewScore.average} />

                <section className="overview">
                    <h2>Overview</h2>
                    <p>{movie.overview}</p>
                </section>

                <section className="stats">
                    <h2>Stats</h2>
                    <dl>
                        <dt>Runtime</dt>
                        <dd>{movie.runtime} minutes</dd>

                        <dt>Rating</dt>
                        <dd>{movie.reviewScore.average.toFixed(1)}/10</dd>

                        <dt>Number of reviews</dt>
                        <dd>{movie.reviewScore.count.toLocaleString()}</dd>

                        {movie.budget !== undefined && (
                            <>
                                <dt>Budget</dt>
                                <dd>{formatMoney(movie.budget)}</dd>
                            </>
                        )}

                        {movie.boxOffice !== undefined && (
                            <>
                                <dt>Box office</dt>
                                <dd>{formatMoney(movie.boxOffice)}</dd>
                            </>
                        )}
                    </dl>
                </section>

                <section className="cast">
                    <h2>Director</h2>
                    <ul>
                        <li>{movie.director.name}</li>
                    </ul>

                    <h2>Cast</h2>
                    <ul>
                        {movie.actors.map(actor => (
                            <li key={actor.id}>{actor.name}</li>
                        ))}
                    </ul>
                </section>

                <p>
                    <Link to="/">Back to Movies</Link>
                </p>
            </div>
        </main>
    );
}
