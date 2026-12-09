
import PokeCard from './PokeCard';
import '../styles/Pokedex.css';

interface PokedexProps {
    dexNumbers: number[];
}

function Pokedex({ dexNumbers }: PokedexProps) {
    return (
        <div className="Pokedex">
            {dexNumbers.map((number) => (
                <PokeCard key={number} dexNumber={number} />
            ))}
        </div>
    );
}

export default Pokedex;
