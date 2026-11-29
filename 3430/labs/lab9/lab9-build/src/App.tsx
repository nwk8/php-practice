import './styles/App.css';
import SearchContact from './components/SearchContact';

export default function App() {
    return (
        <div className="App">
            <header>
                <h1>My Address Book</h1>
            </header>
            <main>
                <SearchContact />
            </main>
            <footer>&copy; COIS-3430H, Inc. 2026 &mdash; Built by {'{name}'}</footer>
        </div>
    );
}
