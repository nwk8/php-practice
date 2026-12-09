import '../styles/views/Movie.css';

export default function Movie() {
    return (
        <main className="Movie">
            <img
                className="poster"
                src=""
                width="800"
                height="1185"
                alt=""
            />

            <div>
                <hgroup className="title">
                    <h1>Title</h1>
                    <p>
                        <span>Genre, Genre</span> &middot; <span>YYYY</span>
                    </p>
                </hgroup>

                <section className="overview">
                    <p>
                        {/* TODO */}
                    </p>
                </section>

                <section className="stats">
                    <h2>Stats</h2>
                    {/* TODO */}
                </section>

                <section className="cast">
                    <h2>Cast</h2>
                    {/* TODO */}
                </section>
            </div>

        </main>
    );
}
