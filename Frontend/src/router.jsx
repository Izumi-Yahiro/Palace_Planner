import { createBrowserRouter } from "react-router-dom";
import AdminLayout from "./components/AdminLayout";
import AdminDashboard from "./views/admin/Dashboard";
import PalaceManagement from "./views/admin/PalaceManagement";
import MenuManagement from "./views/admin/MenuManagement";
import BookingManagement from "./views/admin/BookingManagement";
import CalendarView from "./views/admin/CalendarView";
import UserManagement from "./views/admin/UserManagement";
import HomePage from "./views/user/HomePage";
import VenuesPage from "./views/user/VenuesPage";
import UserProfile from "./views/user/UserProfile";
import UserDashboard from "./views/user/UserDashboard";
import VenueDetails from "./views/user/VenueDetails";
import BookingDetails from "./views/user/BookingDetails";
import Login from "./views/login";
import Register from "./views/register";

const router = createBrowserRouter([
  {
    path: "/",
    element: <HomePage />,
  },
  {
    path: "/venues",
    element: <VenuesPage />,
  },
  {
    path: "/venue/:id",
    element: <VenueDetails />,
  },
  {
    path: "/login",
    element: <Login />,
  },
  {
    path: "/register",
    element: <Register />,
  },
  // Admin routes - redirect admin login to main login
  {
    path: "/admin/login",
    element: <Login />,
  },
  {
    path: "/admin",
    element: <AdminLayout />,
    children: [
      {
        index: true,
        element: <AdminDashboard />,
      },
      {
        path: "dashboard",
        element: <AdminDashboard />,
      },
      {
        path: "palaces",
        element: <PalaceManagement />,
      },
      {
        path: "menus",
        element: <MenuManagement />,
      },
      {
        path: "palaces/:palaceId/menu",
        element: <MenuManagement />,
      },
      {
        path: "bookings",
        element: <BookingManagement />,
      },
      {
        path: "calendar",
        element: <CalendarView />,
      },
      {
        path: "users",
        element: <UserManagement />,
      },
    ],
  },
  // User routes
  {
    path: "/user/dashboard",
    element: <UserDashboard />,
  },
  {
    path: "/user/profile",
    element: <UserProfile />,
  },
  {
    path: "/booking/:id",
    element: <BookingDetails />,
  },
]);

export default router;
