
<!doctype html>
<html lang="el">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>{{ config('app.name') }}</title>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.classList.toggle('dark', savedTheme === 'dark');
    </script>
</head>

<body class="bg-gray-200 dark:bg-gray-950 min-h-screen flex items-center justify-center p-6 overflow-x-hidden relative transition-colors duration-300">

    <div class="absolute top-2 right-2">
        <div
            id="themeToggle"
            class="w-10 h-10 bg-db rounded-full hover:bg-db/90 text-white flex items-center justify-center cursor-pointer"
            title="Αλλαγή θέματος"
        >
            <i id="themeIcon" class="fa-regular fa-lightbulb"></i>
        </div>
    </div>

    <div class="flex flex-col gap-4 w-full max-w-lg min-w-0">

        <!-- Logo -->
        <div class="flex items-center justify-center">
            <img src="{{ asset('images/wattly.png') }}" alt="Wattly" class="w-64" />
        </div>

        <!-- Upload Card -->
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-md p-8 w-full min-w-0 transition-colors duration-300">

            <h1 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">
                Ανάλυση λογαριασμού ρεύματος
            </h1>

            <p class="text-gray-500 dark:text-gray-400 mb-6">
                Ανέβασε τον λογαριασμό σου σε PDF ή εικόνα.
            </p>

            <form
                action="{{ route('bills.upload') }}"
                method="POST"
                enctype="multipart/form-data"
                id="uploadForm"
            >
                @csrf

                <!-- Drag & Drop Zone -->
                <div
                    id="drop-zone"
                    class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-8 mb-4 text-center cursor-pointer hover:border-db dark:hover:border-blue-400 transition w-full min-w-0 overflow-hidden"
                >

                    <input
                        type="file"
                        id="bill"
                        name="bill"
                        accept=".pdf,.jpg,.jpeg,.png"
                        class="hidden"
                    >

                    <div class="flex flex-col items-center gap-3">

                        <svg
                            class="w-10 h-10 text-gray-400 dark:text-gray-500"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M12 12v9m0-9l-3 3m3-3l3 3"
                            />
                        </svg>

                        <p class="text-gray-700 dark:text-gray-200 font-medium">
                            Σύρετε τον λογαριασμό σας εδώ
                        </p>

                        <p class="text-gray-400 dark:text-gray-500 text-sm">
                            ή
                        </p>

                        <button
                            type="button"
                            id="browse-button"
                            class="bg-db hover:bg-db/90 text-white font-semibold px-5 py-2 rounded-lg cursor-pointer"
                        >
                            Επιλογή αρχείου
                        </button>

                        <p class="text-gray-400 dark:text-gray-500 text-xs">
                            PDF, JPG ή PNG (μέχρι 10MB)
                        </p>

                        <!-- Selected File -->
                        <div
                            id="selected-file"
                            class="hidden items-center gap-3 mt-2 w-full min-w-0"
                        >
                            <div class="border border-gray-300 dark:border-gray-600 flex items-center justify-between gap-2 rounded p-0.5 w-full min-w-0">

                                <p
                                    id="file-name"
                                    class="text-sm text-blue-600 dark:text-blue-400 font-medium px-3 flex-1 min-w-0 overflow-hidden text-ellipsis whitespace-nowrap"
                                ></p>

                                <button
                                    type="button"
                                    id="remove-file"
                                    class="text-sm text-red-600 hover:text-red-800 font-medium w-6 h-6 rounded bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 flex items-center justify-center cursor-pointer shrink-0"
                                >
                                    X
                                </button>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- Validation Error -->
                @error('bill')
                    <div class="text-red-500 text-sm mb-4">
                        <p><strong>Upload Error:</strong></p>
                        <p>{{ $message }}</p>
                        <p class="text-xs mt-1">Error details: {{ $errors->first('bill') }}</p>
                    </div>
                @enderror

                <!-- Submit Button -->
                <button
                    type="submit"
                    id="uploadButton"
                    disabled
                    class="w-full bg-db hover:bg-db/90 text-white font-semibold py-3 rounded-lg flex items-center justify-center gap-2 relative group disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-db cursor-pointer"
                >
                    <div id="uploadSpinner" class="loader hidden"></div>

                    <span id="uploadButtonText">
                        Επόμενο
                    </span>

                    <div
                        id="uploadArrow"
                        class="absolute right-4 top-1/2 -translate-y-1/2 opacity-0 transition-all duration-300 group-hover:translate-x-1"
                    >
                        →
                    </div>
                </button>

            </form>
        </div>
    </div>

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

        // Upload functionality
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('bill');
        const browseButton = document.getElementById('browse-button');
        const fileName = document.getElementById('file-name');
        const selectedFile = document.getElementById('selected-file');
        const removeButton = document.getElementById('remove-file');

        const uploadForm = document.getElementById('uploadForm');
        const uploadButton = document.getElementById('uploadButton');
        const uploadSpinner = document.getElementById('uploadSpinner');
        const uploadButtonText = document.getElementById('uploadButtonText');
        const uploadArrow = document.getElementById('uploadArrow');

        browseButton.addEventListener('click', (event) => {
            event.stopPropagation();
            fileInput.click();
        });

        dropZone.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', () => {
            showFileName(fileInput.files[0]);
        });

        dropZone.addEventListener('dragover', (event) => {
            event.preventDefault();
            dropZone.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-gray-800');
        });

        dropZone.addEventListener('dragleave', (event) => {
            if (!dropZone.contains(event.relatedTarget)) {
                dropZone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-gray-800');
            }
        });

        dropZone.addEventListener('drop', (event) => {
            event.preventDefault();

            dropZone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-gray-800');

            const files = event.dataTransfer.files;

            if (files.length > 0) {
                fileInput.files = files;
                showFileName(files[0]);
            }
        });

        function showFileName(file) {
            if (!file) return;

            fileName.textContent = file.name;

            selectedFile.classList.remove('hidden');
            selectedFile.classList.add('flex');

            uploadButton.disabled = false;
            uploadArrow.classList.remove('opacity-0');
            uploadArrow.classList.add('opacity-100');
        }

        removeButton.addEventListener('click', (event) => {
            event.stopPropagation();

            fileInput.value = '';

            selectedFile.classList.add('hidden');
            selectedFile.classList.remove('flex');

            fileName.textContent = '';

            uploadButton.disabled = true;

            uploadArrow.classList.add('opacity-0');
            uploadArrow.classList.remove('opacity-100');
        });

        uploadForm.addEventListener('submit', (event) => {
            if (!fileInput.files.length) {
                event.preventDefault();
                return;
            }

            uploadButton.disabled = true;

            uploadButton.classList.add('opacity-70', 'cursor-not-allowed');

            uploadSpinner.classList.remove('hidden');

            uploadArrow.classList.add('hidden');

            uploadButtonText.textContent = 'Επεξεργασία...';
        });
    </script>

</body>
</html>
