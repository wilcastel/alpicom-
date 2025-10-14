<div x-show="activeSection === 'page3'" class="space-y-6">
    <header>
        <h1 class="text-2xl font-bold text-gray-800">Your Orders</h1>
        <p class="text-gray-600">View and manage your recent orders.</p>
    </header>
    <div class="bg-white p-4 rounded-lg shadow-md overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">#ORD12345</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-10</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-green-600">Completed</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">$100.00</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">#ORD67890</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">2023-10-05</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-yellow-600">Pending</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">$50.00</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
