
import '../styles/components/MainNav.css';
import { NavLink } from 'react-router';

export default function MainNav() {
    return (
        <nav className="MainNav">
            <NavLink to="/">Home</NavLink>
            <NavLink to="/actors">Actors</NavLink>
            <NavLink to="/directors">Directors</NavLink>
        </nav>
    );
}
