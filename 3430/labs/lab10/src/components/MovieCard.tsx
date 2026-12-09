
import '../styles/components/MovieCard.css';
import { Link } from 'react-router';
import type { MovieInfoShort } from '../types';
import StarRating from './StarRating';

export default function MovieCard({ id, title, year, reviewScore }: MovieInfoShort) {
    return (
        <article className="MovieCard card">
            <hgroup>
                <h2>{title}</h2>
                <p>{year}</p>
            </hgroup>

            <StarRating score={reviewScore.average} />

            <p>
                <Link to={`/movies/${id}`}>See More</Link>
            </p>
        </article>
    );
}
