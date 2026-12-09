/**
 * Quick information about a movie.
 */
export interface MovieInfoShort {
    /** The movie's IMDB ID. */
    id: string;
    /** The movie's title. */
    title: string;
    /** The year the movie was released. */
    year: number;
    /** Details about the movie's user review score. */
    reviewScore: MovieReviewScore;
}

/**
 * Quick information about a person (actor, director, writer, etc.).
 */
export interface PersonInfoShort {
    /** The person's IMDB ID. */
    id: string;
    /** The person's full name. */
    name: string;
    /** A list of selected movies this person is related to (starred in, directed, wrote, etc.). */
    movies: MovieReference[];
}

/**
 * A reference from a person to a movie.
 */
export interface MovieReference {
    /** The IMDB ID of the movie. */
    id: string;
    /** The movie's title. */
    title: string;
}

/**
 * A reference from a movie back to a person (director, actor, writer, etc.).
 */
export interface PersonReference {
    /** The IMDB ID of the person. */
    id: string;
    /** The person's full name. */
    name: string;
}

/**
 * Details about a movie's user review score.
 *
 * Given as the current average rating and the total number of ratings.
 */
export interface MovieReviewScore {
    /** The average user review score of the movie, as a decimal number between 0 and 10. */
    average: number;
    /** The total number of user reviews for the movie. */
    count: number;
}

/**
 * More detailed information about a movie.
 *
 * @see MovieInfoShort for basic details of the movie.
 */
// MovieInfoLong contains all the properties of MovieInfoShort, minus `id`.
export interface MovieInfoLong extends Omit<MovieInfoShort, 'id'> {
    /** The movie's runtime, in minutes. */
    runtime: number;
    /** The movie's approximate budget in USD, if it has been reported. */
    budget?: number;
    /** The movie's approximate gross box-office earnings in USD, if it has been reported. */
    boxOffice?: number;
    /** A short text description of the premise of the movie. */
    overview: string;
    /** A reference to the person who directed the movie. */
    director: PersonReference;
    /** A list of reference to (some of) the actors who starred in this movie. */
    actors: PersonReference[];
    /** The primary genre(s) of the movie. */
    genres: string[];
    /** A list of user-submitted keywords for the movie. */
    keywords: string[];
}
