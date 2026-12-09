
import '../styles/layouts/ErrorPage.css';
import { Link } from 'react-router';

export default function ErrorPage() {
    return (
        <div className="ErrorPage">
            <main>
                <h1>Something went wrong</h1>
                <p>
                    <Link to="/">Click here to go home</Link>
                </p>
            </main>
        </div>
    );
}
