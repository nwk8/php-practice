import './styles/SearchForm.css';
import { useState } from 'react';

export default function SearchForm() {
    return (
        <form className="SearchForm">
            <input
                type="text"
                name="search"
                placeholder="Name"
            />
            <button type="submit">Find Contacts!</button>
        </form>
    );
}
