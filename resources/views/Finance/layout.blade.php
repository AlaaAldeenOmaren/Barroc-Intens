<x-layouts.app>
    <link rel="stylesheet" href="{{ asset('css/finance.css') }}">
    <main class="finance-app min-h-screen">
        @include('Finance.partials.nav')

        @if (session('finance_message'))
            <p role="status">{{ session('finance_message') }}</p>
        @endif

        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('finance-content')
    </main>

    
</x-layouts.app>
