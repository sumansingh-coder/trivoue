<nav class="w-full text-gray-900 sticky top-0 z-50 p-4 bg-white shadow flex items-center">
    <!-- Logo -->
    <a href="{{ url('/') }}" class="flex items-center">
        <img src="{{ asset('images/logo/logo.png') }}" alt="MyApp Logo" class="h-20 w-auto">
    </a>


    <!-- Spacer to push links to center -->
    <div class="flex-1 flex justify-center space-x-6 font-medium text-xl">
        <a href="{{ url('/') }}"
           class="{{ request()->is('/') ? 'text-blue-600 font-semibold underline' : 'text-gray-800 hover:underline' }}">
            Home
        </a>
        <a href="{{ url('/service') }}"
           class="{{ request()->is('service') ? 'text-blue-600 font-semibold underline' : 'text-gray-800 hover:underline' }}">
            Service
        </a>
        <a href="{{ url('/careers') }}"
           class="{{ request()->is('careers') ? 'text-blue-600 font-semibold underline' : 'text-gray-800 hover:underline' }}">
            Careers
        </a>
        <a href="{{ url('/about') }}"
           class="{{ request()->is('about') ? 'text-blue-600 font-semibold underline' : 'text-gray-800 hover:underline' }}">
            About Us
        </a>
        <a href="{{ url('/contact') }}"
           class="{{ request()->is('contact') ? 'text-blue-600 font-semibold underline' : 'text-gray-800 hover:underline' }}">
            Contact Us
        </a>
    </div>
</nav>
