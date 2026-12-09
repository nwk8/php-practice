
import type { LoaderFunctionArgs } from 'react-router';
import type { MovieInfoLong } from '../types';

export async function movieLoader({ params }: LoaderFunctionArgs): Promise<MovieInfoLong> {
    const id = params.id;

    if (!id || !/^tt\d+$/.test(id)) {
        throw new Response('Invalid movie ID', { status: 400 });
    }

    const response = await fetch(`/data/movies/${id}.json`, {
        headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
        throw response;
    }

    return response.json();
}
