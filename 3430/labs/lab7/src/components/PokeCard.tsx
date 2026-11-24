import '../styles/PokeCard.css';

interface PokeCardProps {
    dexNumber: number;
}

function PokeCard({ dexNumber }: PokeCardProps) {

    return (
        <div className="PokeCard">
            <h2>Pokémon #{dexNumber}</h2>

            <img
                src={`https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/${dexNumber}.png`}
                alt={`Pokemon ${dexNumber}`}
            />
        </div>
    );
}

export default PokeCard;