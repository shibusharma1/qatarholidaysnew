<!-- Newsletter Popup/Floating Subscribe -->
<div class="fixed bottom-4 right-4 bg-white rounded-lg shadow-xl p-4 max-w-sm hidden md:block z-40">
    <div class="flex items-start">
        <div class="flex-1">
            <h4 class="font-bold text-gray-800 mb-1">Subscribe to our newsletter</h4>
            <p class="text-sm text-gray-600 mb-3">Get exclusive offers and updates</p>
            <form class="flex">
                <input type="email" placeholder="Your email" 
                       class="flex-1 px-3 py-2 border rounded-l-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-r-lg hover:bg-amber-700 transition">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
        <button class="ml-2 text-gray-400 hover:text-gray-600" onclick="this.parentElement.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>