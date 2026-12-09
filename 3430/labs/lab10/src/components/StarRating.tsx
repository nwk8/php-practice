import '../styles/components/StarRating.css';
import star from '../assets/star.svg?no-inline';

export default function StarRating({ score }: { score: number }) {
    return (
        <div className="StarRating">
            <p className="score">
                {score.toFixed(1)}/10
                <img src={star} alt="stars" />
            </p>
        </div>
    );
}
