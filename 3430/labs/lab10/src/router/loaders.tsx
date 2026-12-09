import type { LoaderFunctionArgs } from 'react-router';
import type { MovieInfoLong } from '../types';

/**
 * Returns a promise that takes `ms` milliseconds to resolve.
 *
 * This can be used to add an artificial delay to a loader during testing:
 *
 * @example
 * async function doStuffSlow() {
 *     await sleep(500);
 *     return doStuff();
 * }
 */
const sleep = (ms: number) => new Promise(resolve => setTimeout(resolve, ms));

export async function movieLoader({ params }: LoaderFunctionArgs): Promise<MovieInfoLong> {
    // TODO
}
