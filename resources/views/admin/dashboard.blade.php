<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palace Planner - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen">
    <div id="app" class="p-8">
        <!-- Header -->
        <div class="bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-8 text-white mb-8">
            <h1 class="text-3xl font-bold mb-2">Palace Planner Admin Dashboard</h1>
            <p class="text-blue-100 text-lg">Welcome to your palace empire management</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-100 to-purple-100 text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Venues</p>
                        <p class="text-3xl font-bold text-gray-900">[[ stats.totalPalaces ]]</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-100 to-green-100 text-emerald-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                        <p class="text-3xl font-bold text-gray-900">[[ stats.totalBookings ]]</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-purple-100 to-pink-100 text-purple-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-3xl font-bold text-gray-900">[[ stats.totalUsers ]]</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
                <div class="flex items-center">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-100 to-yellow-100 text-amber-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                        <p class="text-3xl font-bold text-gray-900">₹[[ stats.revenue ]]</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Bookings</h2>
            <div v-if="bookings.length === 0" class="text-center py-8 text-gray-500">
                No recent bookings found
            </div>
            <div v-else class="space-y-4">
                <div v-for="booking in bookings.slice(0, 5)" :key="booking.id" class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200/50">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">[[ booking.palace?.name || 'Palace' ]]</p>
                        <p class="text-xs text-gray-500">[[ formatDate(booking.date) ]] • [[ booking.guest_count ]] guests</p>
                    </div>
                    <span :class="getStatusClass(booking.status)" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                        [[ booking.status ]]
                    </span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        createApp({
            delimiters: ['[[', ']]'],
            data() {
                return {
                    stats: {
                        totalPalaces: 0,
                        totalBookings: 0,
                        totalUsers: 0,
                        revenue: 0
                    },
                    bookings: []
                }
            },
            mounted() {
                this.loadDashboardData();
            },
            methods: {
                async loadDashboardData() {
                    try {
                        // Load stats
                        const statsResponse = await axios.get('/api/users/stats');
                        this.stats = statsResponse.data;

                        // Load recent bookings
                        const bookingsResponse = await axios.get('/api/admin/bookings');
                        this.bookings = bookingsResponse.data;
                    } catch (error) {
                        console.error('Error loading dashboard data:', error);
                    }
                },
                formatDate(dateString) {
                    return new Date(dateString).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                },
                getStatusClass(status) {
                    switch (status) {
                        case 'confirmed': return 'bg-emerald-100 text-emerald-800 border border-emerald-200';
                        case 'pending': return 'bg-amber-100 text-amber-800 border border-amber-200';
                        case 'cancelled': return 'bg-red-100 text-red-800 border border-red-200';
                        default: return 'bg-gray-100 text-gray-800 border border-gray-200';
                    }
                }
            }
        }).mount('#app');
    </script>
</body>
</html> 