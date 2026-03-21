<footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <!-- Company Info -->
            <div>
                <h3 class="text-2xl font-bold mb-4">Qatar Holidays <span class="text-sm text-gray-400">DMC</span></h3>
                <p class="text-gray-400 mb-4">
                    Experience Qatar's beauty with curated itineraries, VIP transfers, and five-star hospitality.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-amber-500 transition">About Us</a></li>
                    <li><a href="{{ route('tours.index') }}" class="text-gray-400 hover:text-amber-500 transition">Tours</a></li>
                    <li><a href="{{ route('activities.index') }}" class="text-gray-400 hover:text-amber-500 transition">Activities</a></li>
                    <li><a href="{{ route('transfers.index') }}" class="text-gray-400 hover:text-amber-500 transition">Transfers</a></li>
                    <li><a href="{{ route('events.index') }}" class="text-gray-400 hover:text-amber-500 transition">Events</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Support</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-400 hover:text-amber-500 transition">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-amber-500 transition">Contact Us</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-amber-500 transition">Privacy Policy</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-amber-500 transition">Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <i class="fas fa-phone-alt text-amber-500 mt-1 mr-3"></i>
                        <span class="text-gray-400">+974 7474 0441</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-envelope text-amber-500 mt-1 mr-3"></i>
                        <span class="text-gray-400">info@qatarholidays.com</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt text-amber-500 mt-1 mr-3"></i>
                        <span class="text-gray-400">Doha, Qatar</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-800 pt-8 text-center">
            <p class="text-gray-400">&copy; {{ date('Y') }} Qatar Holidays DMC. All rights reserved.</p>
        </div>
    </div>
</footer>