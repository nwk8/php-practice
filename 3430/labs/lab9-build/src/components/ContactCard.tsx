
import './styles/ContactCard.css';
import { Contact } from '../types/Contact';

export default function ContactCard({
    id,
    name,
    email,
    phone,
    phoneType,
    contactTypes,
    dateAdded,
}: Contact) {
    return (
        <div className="ContactCard">
            <h3>{name}</h3>
            <p>Email: {email}</p>
            <p>Phone: {phoneType ? `[${phoneType.toLowerCase()}] ` : ''}{phone || 'N/A'}</p>
        </div>
    );
}
