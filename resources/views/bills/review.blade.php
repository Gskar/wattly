
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>{{ config('app.name') }} - Έλεγχος στοιχείων</title>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.classList.toggle('dark', savedTheme === 'dark');
    </script>
</head>

<body class="bg-gray-200 dark:bg-gray-950 min-h-screen flex items-center justify-center p-6 relative transition-colors duration-300">

    <div class="absolute top-2 right-2">
        <div
            id="themeToggle"
            class="w-10 h-10 bg-db rounded-full hover:bg-db/90 text-white flex items-center justify-center cursor-pointer"
            title="Αλλαγή θέματος"
        >
            <i id="themeIcon" class="fa-regular fa-lightbulb"></i>
        </div>
    </div>

    <div id="layoutWrapper" class="flex flex-col gap-4 w-full max-w-2xl">

        <!-- Logo -->
        <div class="flex items-center justify-center">
            <a href="{{ route('bills.index') }}">
                <img src="{{ asset('images/wattly.png') }}" alt="Wattly" class="w-64" />
            </a>
        </div>

        <!-- Panels -->
        <div id="panelsGrid" class="grid grid-cols-1 gap-6 items-stretch">

            <!-- Bill Preview -->
            <div
                id="previewPanel"
                class="hidden bg-white dark:bg-gray-900 dark:text-white rounded-xl shadow-md p-6 h-full min-w-0 transition-colors duration-300"
            >
                <div class="flex items-center justify-between mb-3">
                    <h1 class="text-2xl font-bold">
                        Προεπισκόπηση λογαριασμού
                    </h1>

                    @if ($mimeType === 'application/pdf')
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                id="zoomOut"
                                class="w-9 h-9 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-db hover:text-white transition"
                                title="Σμίκρυνση"
                            >
                                <i class="fa-solid fa-minus"></i>
                            </button>

                            <div class="flex items-center h-9 border border-gray-300 dark:border-gray-600 rounded-lg text-sm p-1">
                                <span id="zoomPercentage" class="px-2 min-w-[55px] text-center">
                                    100%
                                </span>

                                <span
                                    id="zoomReset"
                                    class="h-full flex items-center hover:bg-db hover:text-white transition cursor-pointer px-2 rounded"
                                    title="Επαναφορά zoom"
                                >
                                    <i class="fa-solid fa-rotate-left"></i>
                                </span>
                            </div>

                            <button
                                type="button"
                                id="zoomIn"
                                class="w-9 h-9 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-db hover:text-white transition"
                                title="Μεγέθυνση"
                            >
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    @endif
                </div>

                @if ($mimeType === 'application/pdf')
                    <div
                        id="pdfPreviewContainer"
                        class="h-[700px] overflow-y-auto rounded-lg border dark:border-gray-700 bg-gray-100 dark:bg-gray-800 p-4"
                    ></div>
                @else
                    <div
                        id="imagePreviewContainer"
                        class="relative h-[700px] flex items-center justify-center overflow-hidden rounded-lg"
                    >
                        <img
                            id="previewImage"
                            src="{{ route('bills.preview', basename($filePath)) }}"
                            alt="Προεπισκόπηση λογαριασμού"
                            class="max-w-full max-h-full object-contain rounded-lg border dark:border-gray-700"
                        >

                        <!-- <div
                            id="imageHighlight"
                            class="hidden absolute pointer-events-none border-2 border-red-500 bg-yellow-300/30 rounded-sm"
                            style="z-index: 5;"
                        ></div> -->

                        <div
                            id="imageMagnifier"
                            class="hidden absolute pointer-events-none rounded-full border-2 border-white shadow-lg"
                            style="
                                width: 300px;
                                height: 300px;
                                background-repeat: no-repeat;
                                z-index: 10;
                            "
                        ></div>
                    </div>
                @endif
            </div>

            <!-- Form Panel -->
            <div
                id="formPanel"
                class="bg-white dark:bg-gray-900 dark:text-white rounded-xl shadow-md p-8 w-full min-w-0 h-full flex flex-col transition-colors duration-300"
            >

                <div class="flex items-center justify-between mb-2">
                    <h1 class="text-2xl font-bold flex-1">
                        Έλεγχος στοιχείων παροχής
                    </h1>

                    <button
                        type="button"
                        id="previewToggle"
                        class="flex items-center gap-2 border border-gray-300 dark:border-gray-600 rounded-lg px-2 py-1 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-db hover:text-white transition cursor-pointer"
                    >
                        <span id="previewToggleText">
                            Προβολή λογαριασμού
                        </span>

                        <span id="previewToggleArrow" class="transition-transform">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </button>
                </div>

                <p class="text-gray-500 dark:text-gray-400 mb-6">
                    Ελέγξτε τα στοιχεία και διορθώστε όσα χρειάζονται.
                </p>

                <form action="{{ route('bills.submit') }}" method="POST" class="flex-1 flex flex-col gap-4">
                    @csrf

                    <div class="space-y-4 flex-1">
                        @foreach ([
                            'full_name' => 'Ονοματεπώνυμο',
                            'address' => 'Διεύθυνση',
                            'postal_code' => 'ΤΚ',
                            'city' => 'Πόλη / Περιοχή',
                            'supply_number' => 'Αριθμός παροχής',
                        ] as $field => $label)

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-sm font-medium">
                                        {{ $label }}
                                    </label>

                                    @php
                                        $confidenceLevel = $confidence[$field] ?? 'low';
                                    @endphp

                                    @if ($confidenceLevel === 'high')
                                        <span class="text-xs font-medium text-green-600 dark:text-green-400">
                                            <i class="fa-solid fa-circle-check mr-1"></i>
                                            Υψηλή αξιοπιστία
                                        </span>
                                    @elseif ($confidenceLevel === 'medium')
                                        <span class="text-xs font-medium text-yellow-600 dark:text-yellow-400">
                                            <i class="fa-solid fa-circle-exclamation mr-1"></i>
                                            Μέτρια αξιοπιστία
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-red-600 dark:text-red-400">
                                            <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                                            Χρειάζεται έλεγχο
                                        </span>
                                    @endif
                                </div>

                                <input
                                    type="text"
                                    name="{{ $field }}"
                                    value="{{ old($field, $data[$field] ?? '') }}"
                                    data-validation-field
                                    class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg p-3 focus:border-db focus:outline-none @error($field) !border-red-500 @enderror"
                                >

                                <p
                                    class="text-red-500 text-sm mt-1 @error($field) @else hidden @enderror"
                                    data-error-for="{{ $field }}"
                                >
                                    @error($field)
                                        {{ $message }}
                                    @enderror
                                </p>
                            </div>

                        @endforeach
                    </div>

                    <button
                        type="submit"
                        id="submitButton"
                        disabled
                        class="w-full bg-db text-white font-semibold py-3 rounded-lg flex items-center justify-center gap-2 relative group disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-db cursor-pointer"
                    >
                        Υποβολή στοιχείων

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

        const fieldCoordinates = @json($coordinates);
        const previewUrl = @json(route('bills.preview', basename($filePath)));
        const mimeType = @json($mimeType);

        // PDF rendering
        document.addEventListener('DOMContentLoaded', async () => {
            if (mimeType === 'application/pdf') {
                const pdfContainer = document.getElementById('pdfPreviewContainer');

                try {
                    await window.renderPdf(previewUrl, pdfContainer);
                } catch (error) {
                    console.error('PDF rendering error:', error);
                    pdfContainer.textContent = 'Δεν ήταν δυνατή η εμφάνιση του PDF.';
                }
            }
        });

        // Preview toggle
        const layoutWrapper = document.getElementById('layoutWrapper');
        const panelsGrid = document.getElementById('panelsGrid');
        const previewPanel = document.getElementById('previewPanel');
        const previewToggle = document.getElementById('previewToggle');
        const previewToggleText = document.getElementById('previewToggleText');
        const previewToggleArrow = document.getElementById('previewToggleArrow');

        previewToggle.addEventListener('click', () => {
            const isHidden = previewPanel.classList.contains('hidden');

            if (isHidden) {
                previewPanel.classList.remove('hidden');

                layoutWrapper.classList.remove('max-w-2xl');
                layoutWrapper.classList.add('max-w-7xl');

                panelsGrid.classList.add('lg:grid-cols-2');

                previewToggleText.textContent = 'Απόκρυψη λογαριασμού';
                previewToggleArrow.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            } else {
                previewPanel.classList.add('hidden');

                layoutWrapper.classList.remove('max-w-7xl');
                layoutWrapper.classList.add('max-w-2xl');

                panelsGrid.classList.remove('lg:grid-cols-2');

                previewToggleText.textContent = 'Προβολή λογαριασμού';
                previewToggleArrow.innerHTML = '<i class="fa-solid fa-eye"></i>';
            }
        });

        // PDF field highlighting
        // function highlightPdfField(fieldName) {
        //     if (mimeType !== 'application/pdf') {
        //         return;
        //     }

        //     const coordinate = fieldCoordinates?.[fieldName];

        //     if (
        //         !coordinate ||
        //         coordinate.page == null ||
        //         coordinate.x == null ||
        //         coordinate.y == null ||
        //         coordinate.width == null ||
        //         coordinate.height == null
        //     ) {
        //         return;
        //     }

        //     const pdfContainer = document.getElementById('pdfPreviewContainer');

        //     // Hide all existing highlights
        //     pdfContainer.querySelectorAll('[data-pdf-highlight]').forEach(overlay => {
        //         overlay.classList.add('hidden');
        //     });

        //     const pageWrapper = pdfContainer.querySelector(
        //         `[data-page="${coordinate.page}"]`
        //     );

        //     if (!pageWrapper) {
        //         return;
        //     }

        //     let overlay = pageWrapper.querySelector('[data-pdf-highlight]');

        //     // Create the overlay if it does not exist
        //     if (!overlay) {
        //         overlay = document.createElement('div');
        //         overlay.dataset.pdfHighlight = 'true';

        //         overlay.className = 'absolute inset-0 pointer-events-none hidden';

        //         const rectangle = document.createElement('div');
        //         rectangle.dataset.highlightRectangle = 'true';

        //         rectangle.className = 'absolute border-2 border-red-500 bg-yellow-300/30 rounded-sm';

        //         overlay.appendChild(rectangle);
        //         pageWrapper.appendChild(overlay);
        //     }

        //     const rectangle = overlay.querySelector('[data-highlight-rectangle]');

        //     // Coordinates are normalized from 0 to 1000
        //     // Add padding around the detected coordinates
        //     const horizontalPadding = 3;
        //     const verticalPadding = 1;

        //     rectangle.style.left = `${Math.max(0, coordinate.x / 10 - horizontalPadding)}%`;
        //     rectangle.style.top = `${Math.max(0, coordinate.y / 10 - verticalPadding)}%`;
        //     rectangle.style.width = `${Math.min(100 - (coordinate.x / 10 - horizontalPadding), coordinate.width / 10 + horizontalPadding * 2)}%`;
        //     rectangle.style.height = `${Math.min(100 - (coordinate.y / 10 - verticalPadding), coordinate.height / 10 + verticalPadding * 2)}%`;

        //     overlay.classList.remove('hidden');

        //     // Scroll to the corresponding PDF page
        //     const containerRect = pdfContainer.getBoundingClientRect();
        //     const pageRect = pageWrapper.getBoundingClientRect();

        //     const scrollPosition =
        //         pageRect.top - containerRect.top + pdfContainer.scrollTop;

        //     pdfContainer.scrollTo({
        //         top: scrollPosition - 20,
        //         behavior: 'smooth'
        //     });
        // }

        // Image field highlighting
        // function highlightImageField(fieldName) {
        //     if (mimeType === 'application/pdf') {
        //         return;
        //     }

        //     const coordinate = fieldCoordinates?.[fieldName];

        //     const imageContainer = document.getElementById('imagePreviewContainer');
        //     const previewImage = document.getElementById('previewImage');
        //     const highlight = document.getElementById('imageHighlight');

        //     if (!coordinate || !imageContainer || !previewImage || !highlight) {
        //         return;
        //     }

        //     if (
        //         coordinate.x == null ||
        //         coordinate.y == null ||
        //         coordinate.width == null ||
        //         coordinate.height == null
        //     ) {
        //         highlight.classList.add('hidden');
        //         return;
        //     }

        //     if (!previewImage.complete || !previewImage.naturalWidth) {
        //         return;
        //     }

        //     const imageRect = previewImage.getBoundingClientRect();
        //     const containerRect = imageContainer.getBoundingClientRect();

        //     const horizontalPadding = 3;
        //     const verticalPadding = 1;

        //     const x = coordinate.x / 1000;
        //     const y = coordinate.y / 1000;
        //     const width = coordinate.width / 1000;
        //     const height = coordinate.height / 1000;

        //     const left = Math.max(0, x - horizontalPadding / 100);
        //     const top = Math.max(0, y - verticalPadding / 100);

        //     const right = Math.min(1, x + width + horizontalPadding / 100);
        //     const bottom = Math.min(1, y + height + verticalPadding / 100);

        //     highlight.style.left =
        //         `${imageRect.left - containerRect.left + left * imageRect.width}px`;

        //     highlight.style.top =
        //         `${imageRect.top - containerRect.top + top * imageRect.height}px`;

        //     highlight.style.width =
        //         `${(right - left) * imageRect.width}px`;

        //     highlight.style.height =
        //         `${(bottom - top) * imageRect.height}px`;

        //     highlight.classList.remove('hidden');
        // }

        // Image magnifier
        const imageContainer = document.getElementById('imagePreviewContainer');
        const previewImage = document.getElementById('previewImage');
        const magnifier = document.getElementById('imageMagnifier');

        if (previewImage && magnifier) {
            const zoom = 2.5;

            imageContainer.addEventListener('mouseenter', () => {
                magnifier.classList.remove('hidden');
            });

            imageContainer.addEventListener('mouseleave', () => {
                magnifier.classList.add('hidden');
            });

            imageContainer.addEventListener('mousemove', (event) => {
                const imageRect = previewImage.getBoundingClientRect();
                const containerRect = imageContainer.getBoundingClientRect();

                const mouseX = event.clientX - imageRect.left;
                const mouseY = event.clientY - imageRect.top;

                if (
                    mouseX < 0 ||
                    mouseY < 0 ||
                    mouseX > imageRect.width ||
                    mouseY > imageRect.height
                ) {
                    magnifier.classList.add('hidden');
                    return;
                }

                magnifier.classList.remove('hidden');

                const lensSize = magnifier.offsetWidth;

                const left = event.clientX - containerRect.left - lensSize / 2;
                const top = event.clientY - containerRect.top - lensSize / 2;

                magnifier.style.left = `${left}px`;
                magnifier.style.top = `${top}px`;

                magnifier.style.backgroundImage = `url("${previewImage.src}")`;
                magnifier.style.backgroundSize =
                    `${imageRect.width * zoom}px ${imageRect.height * zoom}px`;

                magnifier.style.backgroundPosition =
                    `${-(mouseX * zoom - lensSize / 2)}px ${-(mouseY * zoom - lensSize / 2)}px`;
            });
        }

        // Field validation
        const validationUrl = @json(route('bills.validate'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        const fields = document.querySelectorAll('[data-validation-field]');
        const submitButton = document.getElementById('submitButton');

        // Activate PDF or image highlight when a field is selected
        // fields.forEach(field => {
        //     field.addEventListener('focus', () => {
        //         if (mimeType === 'application/pdf') {
        //             highlightPdfField(field.name);
        //         } else {
        //             highlightImageField(field.name);
        //         }
        //     });
        // });

        // PDF zoom controls
        let pdfZoom = 1;

        const zoomPercentage = document.getElementById('zoomPercentage');

        function updateZoom() {
            window.setPdfZoom(pdfZoom);
            zoomPercentage.textContent = `${Math.round(pdfZoom * 100)}%`;
        }

        document.getElementById('zoomIn')?.addEventListener('click', () => {
            pdfZoom = Math.min(3, pdfZoom + 0.25);
            updateZoom();
        });

        document.getElementById('zoomOut')?.addEventListener('click', () => {
            pdfZoom = Math.max(0.5, pdfZoom - 0.25);
            updateZoom();
        });

        document.getElementById('zoomReset')?.addEventListener('click', () => {
            pdfZoom = 1;
            updateZoom();
        });

        function updateSubmitButton() {
            const uploadArrow = document.getElementById('uploadArrow');

            const allFieldsFilled = Array.from(fields).every(field =>
                field.value.trim() !== ''
            );

            submitButton.disabled = !allFieldsFilled;

            submitButton.classList.toggle('opacity-50', !allFieldsFilled);
            submitButton.classList.toggle('cursor-not-allowed', !allFieldsFilled);
            submitButton.classList.toggle('hover:bg-db/90', allFieldsFilled);
            submitButton.classList.toggle('cursor-pointer', allFieldsFilled);

            uploadArrow.classList.toggle('opacity-0', !allFieldsFilled);
            uploadArrow.classList.toggle('opacity-100', allFieldsFilled);
        }

        async function validateField(field) {
            const errorElement = document.querySelector(
                `[data-error-for="${field.name}"]`
            );

            try {
                const response = await fetch(validationUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        [field.name]: field.value
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error('Validation request failed');
                }

                const error = result.errors[field.name]?.[0];

                if (error) {
                    errorElement.textContent = error;
                    errorElement.classList.remove('hidden');
                    field.classList.add('!border-red-500');
                } else {
                    errorElement.textContent = '';
                    errorElement.classList.add('hidden');
                    field.classList.remove('!border-red-500');
                }

            } catch (error) {
                console.error(error);
            }
        }

        fields.forEach(field => {
            let timeout;

            field.addEventListener('input', updateSubmitButton);

            field.addEventListener('input', () => {
                clearTimeout(timeout);

                timeout = setTimeout(() => {
                    validateField(field);
                }, 400);
            });

            field.addEventListener('blur', () => {
                clearTimeout(timeout);
                validateField(field);
            });
        });

        updateSubmitButton();
    </script>

</body>
</html>
