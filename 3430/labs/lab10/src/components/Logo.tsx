import '../styles/components/Logo.css';
import logo from '../assets/cassette-vhs.svg';

export default function Logo() {
    return (
        <div className="Logo">
            <img src={logo} alt="" />
            <p>MockBuster</p>
        </div>
    );
}
