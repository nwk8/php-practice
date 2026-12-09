
import '../styles/components/PersonCard.css';
import { Link } from 'react-router';
import type { PersonInfoShort } from '../types';

export default function PersonCard({ name, movies }: PersonInfoShort) {
    return (
        <article className="PersonCard card">
            <h2>{name}</h2>
            <ul>
                {movies.map(movie => (
                    <li key={movie.id}>
                        <Link to={`/movies/${movie.id}`}>
                            {movie.title}
                        </Link>
                    </li>
                ))}
            </ul>
        </article>
    );
}
