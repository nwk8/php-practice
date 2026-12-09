import '../styles/components/PersonCard.css';
import type { PersonInfoShort } from '../types';

export default function PersonCard({ name, movies }: PersonInfoShort) {
    return (
        <article className="PersonCard card">
            <h2>{name}</h2>
            <ul>
                {movies.map(movie => (
                    <li key={movie.id}>
                        {movie.title}
                    </li>
                ))}
            </ul>
        </article>
    );
}
