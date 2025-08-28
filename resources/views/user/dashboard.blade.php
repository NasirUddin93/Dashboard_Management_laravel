<x-app-layout>
    <div class="min-h-screen bg-gray-100 max-w-4xl mx-auto p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Welcome, {{ auth()->user()->name }}</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-gray-600">Total Orders</h2>
                <p class="text-2xl font-bold text-blue-600">15</p>
            </div>
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-gray-600">Wishlist Items</h2>
                <p class="text-2xl font-bold text-purple-600">7</p>
            </div>
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-gray-600">Pending Deliveries</h2>
                <p class="text-2xl font-bold text-yellow-600">2</p>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white shadow rounded-xl p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="p-3">Order ID</th>
                        <th class="p-3">Date</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t">
                        <td class="p-3">#1201</td>
                        <td class="p-3">Aug 25, 2025</td>
                        <td class="p-3">$150.00</td>
                        <td class="p-3"><span class="px-2 py-1 bg-green-200 text-green-800 rounded">Delivered</span></td>
                    </tr>
                    <tr class="border-t">
                        <td class="p-3">#1202</td>
                        <td class="p-3">Aug 20, 2025</td>
                        <td class="p-3">$80.00</td>
                        <td class="p-3"><span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded">Shipped</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Wishlist -->
        <div class="bg-white shadow rounded-xl p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Wishlist</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="border rounded-lg p-4 hover:shadow">
                    <img src="https://via.placeholder.com/150" alt="Product" class="w-full rounded mb-2">
                    <h3 class="font-semibold">Wireless Headphones</h3>
                    <p class="text-gray-500 text-sm">$120</p>
                    <button class="mt-2 bg-blue-500 text-white px-3 py-1 rounded">Add to Cart</button>
                </div>
                <div class="border rounded-lg p-4 hover:shadow">
                    <img src="https://via.placeholder.com/150" alt="Product" class="w-full rounded mb-2">
                    <h3 class="font-semibold">Smart Watch</h3>
                    <p class="text-gray-500 text-sm">$95</p>
                    <button class="mt-2 bg-blue-500 text-white px-3 py-1 rounded">Add to Cart</button>
                </div>
                <div class="border rounded-lg p-4 hover:shadow">
                    <img src="https://via.placeholder.com/150" alt="Product" class="w-full rounded mb-2">
                    <h3 class="font-semibold">Running Shoes</h3>
                    <p class="text-gray-500 text-sm">$60</p>
                    <button class="mt-2 bg-blue-500 text-white px-3 py-1 rounded">Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Profile -->
        <div class="bg-white shadow rounded-xl p-6">
            <h2 class="text-xl font-bold mb-4">My Profile</h2>
            <p><span class="font-semibold">Name:</span> {{ auth()->user()->name }}</p>
            <p><span class="font-semibold">Email:</span> {{ auth()->user()->email }}</p>
            <p><span class="font-semibold">Role:</span> {{ auth()->user()->role }}</p>
            <button class="mt-4 bg-gray-700 text-white px-4 py-2 rounded">Edit Profile</button>
        </div>
    </div>
</x-app-layout>
