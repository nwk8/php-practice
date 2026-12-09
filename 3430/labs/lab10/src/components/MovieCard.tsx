import '../styles/components/MovieCard.css';
import type { MovieInfoShort } from '../types';

export default function MovieCard({ title, year }: MovieInfoShort) {
    return (
        <article className="MovieCard card">
            <hgroup>
                <h2>{title}</h2>
                <p>{year}</p>
            </hgroup>

            {/* TODO */}
        </article>
    );
}
