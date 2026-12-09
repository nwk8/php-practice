
import Pokedex from './components/Pokedex';

function App() {
    const pokemon = [1, 4, 7, 25, 39, 52, 54, 133, 143, 150];

    return (
        <main>
            <h1>My Pokédex</h1>
            <Pokedex dexNumbers={pokemon} />
        </main>
    );
}

export default App;
