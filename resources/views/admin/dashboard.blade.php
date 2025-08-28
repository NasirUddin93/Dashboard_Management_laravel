<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">

        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg">
            <div class="p-6 border-b">
                <h1 class="text-xl font-bold text-blue-600">E-Commerce Admin</h1>
            </div>
            <nav class="mt-6">
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-gray-200">📦 Products</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-gray-200">🛒 Orders</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-gray-200">👥 Customers</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-gray-200">📊 Reports</a>
                <a href="#" class="block px-6 py-2 text-gray-700 hover:bg-gray-200">⚙️ Settings</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-gray-600">Total Sales</h2>
                    <p class="text-2xl font-bold text-green-600">$24,300</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-gray-600">Orders</h2>
                    <p class="text-2xl font-bold text-blue-600">1,240</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-gray-600">Customers</h2>
                    <p class="text-2xl font-bold text-purple-600">3,500</p>
                </div>
            </div>

            <!-- Sales Overview -->
            <div class="bg-white p-6 rounded-xl shadow mb-6">
                <h2 class="text-xl font-bold mb-4">Sales Overview</h2>
                <canvas id="salesChart" height="100"></canvas>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3">Order ID</th>
                            <th class="p-3">Customer</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t">
                            <td class="p-3">#1001</td>
                            <td class="p-3">John Doe</td>
                            <td class="p-3">$120.00</td>
                            <td class="p-3"><span class="px-2 py-1 bg-green-200 text-green-800 rounded">Completed</span></td>
                        </tr>
                        <tr class="border-t">
                            <td class="p-3">#1002</td>
                            <td class="p-3">Jane Smith</td>
                            <td class="p-3">$75.50</td>
                            <td class="p-3"><span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded">Pending</span></td>
                        </tr>
                        <tr class="border-t">
                            <td class="p-3">#1003</td>
                            <td class="p-3">Michael Lee</td>
                            <td class="p-3">$220.40</td>
                            <td class="p-3"><span class="px-2 py-1 bg-red-200 text-red-800 rounded">Cancelled</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Chart.js (for sales chart) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('salesChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Sales',
                    data: [1200, 1900, 3000, 2500, 3200, 4000],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.3)',
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: true } }
            }
        });
    </script>
</x-app-layout>
