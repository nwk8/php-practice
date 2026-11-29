import './styles/SearchContact.css';
import SearchForm from './SearchForm';
import ContactGrid from './ContactGrid';

export default function SearchContact() {
    function handleSearch(name: string): void {
        console.log('Searched for:', name);
    }

    return (
        <div className="SearchContact">
            <SearchForm onSearch={handleSearch} />

            <h2>Contact Entries</h2>

            <ContactGrid />
        </div>
    )
}
