
import './styles/ContactCard.css';
import type { Contact } from '../types/Contact';

export default function ContactCard({
    name,
    email,
    phone,
    phoneType,
}: Contact) {
    return (
        <div className="ContactCard">
            <h3>{name}</h3>
            <p>Email: {email}</p>
            <p>Phone: {phoneType ? `[${phoneType.toLowerCase()}] ` : ''}{phone || 'N/A'}</p>
        </div>
    );
}
