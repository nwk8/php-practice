
import './styles/ContactGrid.css';
import ContactCard from './ContactCard';
import { Contact } from '../types/Contact';

type ContactGridProps = {
    contacts: Contact[];
};

export default function ContactGrid({ contacts }: ContactGridProps) {
    return (
        <section className="ContactGrid">
            {contacts.map((contact) => (
                <ContactCard
                    key={contact.id}
                    {...contact}
                />
            ))}
        </section>
    );
}
