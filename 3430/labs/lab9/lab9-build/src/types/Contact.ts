export type ContactType = 'friend' | 'family' | 'coworker' | 'other';

export type PhoneType = 'Home' | 'Mobile' | 'Work';

/**
 * Type representing an entry in the address book.
 */
export interface Contact {
    id: number,
    name: string,
    email: string,
    phone?: string,
    phoneType?: PhoneType,
    contactTypes?: ContactType[],
    dateAdded: string,
}
