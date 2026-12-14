
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Επιτυχής υποβολή | Wattly</title>

    @vite('resources/css/app.css')

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.classList.toggle('dark', savedTheme === 'dark');
    </script>
</head>

<body class="bg-gray-200 dark:bg-gray-950 min-h-screen flex items-center justify-center p-6 transition-colors duration-300">

    <div class="absolute top-2 right-2">
        <div
            id="themeToggle"
            class="w-10 h-10 bg-db rounded-full hover:bg-db/90 text-white flex items-center justify-center cursor-pointer"
            title="Αλλαγή θέματος"
        >
            <i id="themeIcon" class="fa-regular fa-lightbulb"></i>
        </div>
    </div>

    <main class="flex flex-col gap-4 w-full max-w-lg">

        <!-- Logo -->
        <div class="flex justify-center">
            <a href="{{ route('bills.index') }}">
                <img
                    src="{{ asset('images/wattly.png') }}"
                    alt="Wattly"
                    class="w-64"
                >
            </a>
        </div>

        <!-- Success Card -->
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-md p-8 transition-colors duration-300">

            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-3">
                    Η υποβολή ολοκληρώθηκε!
                </h1>

                <p class="text-gray-600 dark:text-gray-400">
                    Τα στοιχεία σας υποβλήθηκαν επιτυχώς.
                </p>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">

                <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                    Στοιχεία υποβολής
                </h2>

                <div class="space-y-3">

                    @foreach ([
                        'full_name' => 'Ονοματεπώνυμο',
                        'address' => 'Διεύθυνση',
                        'postal_code' => 'Ταχυδρομικός κώδικας',
                        'city' => 'Πόλη / Περιοχή',
                        'supply_number' => 'Αριθμός παροχής',
                    ] as $field => $label)

                        <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                {{ $label }}
                            </p>

                            <p class="font-medium text-gray-800 dark:text-white break-words">
                                {{ $data[$field] }}
                            </p>
                        </div>

                    @endforeach

                </div>

            </div>

            <div class="mt-8">
                <a
                    href="{{ route('bills.index') }}"
                    class="inline-flex items-center justify-center gap-2 w-full bg-db hover:bg-db/90 text-white font-semibold py-3 px-4 rounded-lg transition"
                >
                    <i class="fa-solid fa-house"></i>
                    Επιστροφή στην αρχική
                </a>
            </div>

        </div>

    </main>

    <script>
        // Theme toggle
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        let currentTheme = localStorage.getItem('theme') || 'light';

        function applyTheme(theme) {
            document.documentElement.classList.toggle('dark', theme === 'dark');

            themeIcon.className = theme === 'dark'
                ? 'fa-solid fa-lightbulb'
                : 'fa-regular fa-lightbulb';

            themeToggle.title = theme === 'dark' ? 'Dark mode' : 'Light mode';
        }

        applyTheme(currentTheme);

        themeToggle.addEventListener('click', () => {
            currentTheme = currentTheme === 'light' ? 'dark' : 'light';

            localStorage.setItem('theme', currentTheme);

            applyTheme(currentTheme);
        });
    </script>

</body>
</html>
