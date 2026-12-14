
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σφάλμα επεξεργασίας | Wattly</title>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.classList.toggle('dark', savedTheme === 'dark');
    </script>

    @vite('resources/css/app.css')

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>

<body class="bg-gray-200 dark:bg-gray-950 min-h-screen flex items-center justify-center p-6 relative transition-colors duration-300">

    <div class="absolute top-2 right-2">
        <div id="themeToggle"
             class="w-10 h-10 bg-db rounded-full hover:bg-db/90 text-white flex items-center justify-center cursor-pointer"
             title="Αλλαγή θέματος">
            <i id="themeIcon" class="fa-regular fa-lightbulb"></i>
        </div>
    </div>

    <main class="w-full max-w-lg">
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-md p-8 text-center transition-colors duration-300">

            <div class="text-red-500 text-5xl mb-6">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-3">
                Δεν ήταν δυνατή η επεξεργασία του λογαριασμού
            </h1>

            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Παρουσιάστηκε προσωρινό πρόβλημα κατά την επεξεργασία του λογαριασμού σας.
                Παρακαλούμε δοκιμάστε ξανά σε λίγο.
            </p>

            @if(isset($debugError))
    <div class="mt-4 p-3 bg-red-100 text-red-800 rounded-lg text-left text-sm break-words">
        <strong>Debug error:</strong>
        <p>{{ $debugError }}</p>
    </div>
@endif

            <small class="italic mb-2 text-gray-600 dark:text-gray-400 block">
                Το free plan του Gemini εμφανίζει αυξημένο φόρτο request
            </small>

            <a href="{{ route('bills.index') }}"
               class="inline-flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition">
                <i class="fa-solid fa-arrow-rotate-left"></i>
                Δοκιμή ξανά
            </a>

        </div>
    </main>

    <script>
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
