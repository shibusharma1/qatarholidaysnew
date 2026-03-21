<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="p-6">
        <h1 class="text-3xl font-bold mb-6">Bookings</h1>

        <!-- Tabs -->
        <div class="flex space-x-6 border-b pb-3 mb-6 text-gray-500">
            <a href="#" class="text-red-500 font-semibold">All</a>
            <a href="#">Completed</a>
            <a href="#">Pending</a>
            <a href="#">Processing</a>
            <a href="#">On Hold</a>
            <a href="#">Cancelled</a>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow p-6">
            <table class="w-full text-left">

                <thead>
                    <tr class="text-gray-500 border-b text-sm">
                        <th>#ID</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Row 1 -->
                    <tr class="border-b">
                        <td class="py-4">1</td>
                        <td class="flex items-center gap-3 py-4">
                            <img src="https://via.placeholder.com/60" class="w-14 h-14 rounded-lg">
                            <span>Dubai Tour Package</span>
                        </td>
                        <td>Mar 20, 2026</td>
                        <td>$500</td>
                        <td>
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                Completed
                            </span>
                        </td>
                        <td>
                            <button class="bg-orange-500 text-white px-4 py-2 rounded-full">
                                Detail
                            </button>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr class="border-b">
                        <td class="py-4">2</td>
                        <td class="flex items-center gap-3 py-4">
                            <img src="https://via.placeholder.com/60" class="w-14 h-14 rounded-lg">
                            <span>Maldives Trip</span>
                        </td>
                        <td>Mar 18, 2026</td>
                        <td>$800</td>
                        <td>
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                                Pending
                            </span>
                        </td>
                        <td>
                            <button class="bg-orange-500 text-white px-4 py-2 rounded-full">
                                Detail
                            </button>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr class="border-b">
                        <td class="py-4">3</td>
                        <td class="flex items-center gap-3 py-4">
                            <img src="https://via.placeholder.com/60" class="w-14 h-14 rounded-lg">
                            <span>Thailand Holiday</span>
                        </td>
                        <td>Mar 15, 2026</td>
                        <td>$650</td>
                        <td>
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                                Processing
                            </span>
                        </td>
                        <td>
                            <button class="bg-orange-500 text-white px-4 py-2 rounded-full">
                                Detail
                            </button>
                        </td>
                    </tr>

                    <!-- Row 4 -->
                    <tr>
                        <td class="py-4">4</td>
                        <td class="flex items-center gap-3 py-4">
                            <img src="https://via.placeholder.com/60" class="w-14 h-14 rounded-lg">
                            <span>Bali Tour</span>
                        </td>
                        <td>Mar 10, 2026</td>
                        <td>$700</td>
                        <td>
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Cancelled
                            </span>
                        </td>
                        <td>
                            <button class="bg-orange-500 text-white px-4 py-2 rounded-full">
                                Detail
                            </button>
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>
    </div>
</x-app-layout>