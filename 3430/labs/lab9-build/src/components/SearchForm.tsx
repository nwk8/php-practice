
import './styles/SearchForm.css';
import { useState } from 'react';

type SearchFormProps = {
    onSearch: (search: string) => void;
};

export default function SearchForm({ onSearch }: SearchFormProps) {
    const [search, setSearch] = useState('');

    function handleSubmit(event: React.SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        onSearch(search);
        setSearch('');
    }

    return (
        <form className="SearchForm" onSubmit={handleSubmit}>
            <input
                type="text"
                name="search"
                placeholder="Name"
                value={search}
                onChange={(event) => setSearch(event.target.value)}
            />
            <button type="submit">Find Contacts!</button>
        </form>
    );
}
