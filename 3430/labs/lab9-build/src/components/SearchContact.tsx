
import './styles/SearchContact.css';
import SearchForm from './SearchForm';
import ContactGrid from './ContactGrid';
import type { Contact } from '../types/Contact';
export default function SearchContact() {
    function handleSearch(name: string): void {
        console.log('Searched for:', name);
    }

    const contacts: Contact[] = [
        {
            id: 1,
            name: "Jamie Mitchell",
            email: "jamiemitchell@trentu.ca",
            phone: "(705) 748-1011, 7559",
            phoneType: "Work",
            contactTypes: ["coworker"],
            dateAdded: "2000-07-15",
        },
        {
            id: 2,
            name: "Matthew Brown",
            email: "matthewbrown@trentu.ca",
            contactTypes: ["friend"],
            dateAdded: "2024-09-17",
        },
        {
            id: 3,
            name: "Trevor Hill",
            email: "thill@trentu.ca",
            phone: "(705) 748-1011, 7559",
            phoneType: "Work",
            contactTypes: ["coworker", "friend"],
            dateAdded: "2022-07-04",
        }
    ];

    return (
        <div className="SearchContact">
            <SearchForm onSearch={handleSearch} />

            <h2>Contact Entries</h2>

            <ContactGrid contacts={contacts} />
        </div>
    );
}
