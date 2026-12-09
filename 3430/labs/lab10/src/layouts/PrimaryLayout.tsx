
import '../styles/layouts/PrimaryLayout.css';
import { Outlet } from 'react-router';
import Logo from '../components/Logo';
import MainNav from '../components/MainNav';

export default function PrimaryLayout() {
    return (
        <div className="PrimaryLayout">
            <header>
                <Logo />
                <MainNav />
            </header>

            <Outlet />

            <footer>
                <p>&copy; {new Date().getFullYear()} MockBuster</p>
            </footer>
        </div>
    );
}
