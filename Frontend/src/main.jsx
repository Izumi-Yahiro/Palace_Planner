import React from 'react';
import ReactDOM from 'react-dom/client';
import { RouterProvider } from 'react-router-dom';
import router from './router';
import './index.css';

console.log('Starting Palace Planner app...');

try {
  ReactDOM.createRoot(document.getElementById('root')).render(
    <React.StrictMode>
      <RouterProvider router={router} />
    </React.StrictMode>
  );
  console.log('Palace Planner app rendered successfully');
} catch (error) {
  console.error('Error rendering Palace Planner app:', error);
}