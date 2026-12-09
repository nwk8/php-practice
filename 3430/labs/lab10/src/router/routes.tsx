
import type { RouteObject } from 'react-router';
import Home from '../views/Home';
import Actors from '../views/Actors';
import Directors from '../views/Directors';
import Movie from '../views/Movie';
import PrimaryLayout from '../layouts/PrimaryLayout';
import ErrorPage from '../layouts/ErrorPage';
import { movieLoader } from './loaders';

const routes: RouteObject[] = [
    {
        path: '/',
        element: <PrimaryLayout />,
        errorElement: <ErrorPage />,
        children: [
            {
                index: true,
                element: <Home />,
            },
            {
                path: 'actors',
                element: <Actors />,
            },
            {
                path: 'directors',
                element: <Directors />,
            },
            {
                path: 'movies/:id',
                element: <Movie />,
                loader: movieLoader,
            },
        ],
    },
];

export default routes;
