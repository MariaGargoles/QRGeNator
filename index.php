<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>QRGeNator – QR Code Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="./style.css" rel="stylesheet">
    <script defer src="./functions.js"></script>
</head>

<body class="min-h-screen bg-gradient-to-r from-green-300 to-blue-400 flex items-center justify-center px-4">
    <main class="w-full max-w-xl bg-white rounded-2xl shadow-2xl p-8">
        <!-- Header -->
        <header class="mb-6">
            <h1
                class="text-3xl font-extrabold text-center text-transparent bg-clip-text bg-gradient-to-r from-green-300 to-blue-400">
                QRGeNator
            </h1>
            <p class="text-center text-gray-500 mt-2 text-sm">
                Genera un QR con colores y logotipo opcional. 100% gratis.
            </p>
        </header>

        <form id="myForm" enctype="multipart/form-data" novalidate class="space-y-6" aria-describedby="form-help">
            <!-- Destino -->
            <section aria-labelledby="sec-destino" class="space-y-2">
                <h2 id="sec-destino" class="text-sm font-semibold text-gray-700 tracking-wide uppercase">Destino</h2>
                <label for="urlTo" class="block text-gray-700 text-sm font-medium">Destination URL</label>
                <input type="url" id="urlTo" name="urlTo" required placeholder="https://github.com/tu-usuario/" class="w-full p-3 border border-gray-300 rounded-lg bg-white placeholder-gray-400
                 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    aria-describedby="url-help url-error" />
                <p id="url-help" class="text-xs text-gray-500">Debe empezar por <code>http://</code> o
                    <code>https://</code>.
                </p>
                <p id="url-error" class="hidden text-sm text-red-600">Introduce una URL válida.</p>
            </section>

            <!-- Logotipo -->
            <section aria-labelledby="sec-logo" class="space-y-2">
                <h2 id="sec-logo" class="text-sm font-semibold text-gray-700 tracking-wide uppercase">Logotipo
                    (opcional)</h2>
                <label for="image" class="block text-gray-700 text-sm font-medium">Upload an image</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full p-3 border border-gray-300 rounded-lg bg-white
                 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    aria-describedby="img-help img-error" />
                <p id="img-help" class="text-xs text-gray-500">PNG o JPG cuadrado (recomendado 256×256).</p>
                <p id="img-error" class="hidden text-sm text-red-600">El archivo no es válido o supera el tamaño
                    permitido.</p>

                <!-- Preview de imagen -->
                <div id="imagePreview" class="hidden mt-2">
                    <img alt="Logo preview" class="h-16 w-16 rounded-lg object-cover border border-gray-200" />
                </div>
            </section>

            <!-- Estilo -->
            <section aria-labelledby="sec-style" class="space-y-3">
                <h2 id="sec-style" class="text-sm font-semibold text-gray-700 tracking-wide uppercase">Estilo</h2>
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label for="qr-color" class="block text-sm font-medium text-gray-700">QR Color</label>
                        <input type="color" id="qr-color" value="#000000"
                            class="w-full h-12 rounded-lg border border-gray-300 cursor-pointer" />
                    </div>
                    <div>
                        <label for="bg-color" class="block text-sm font-medium text-gray-700">Background</label>
                        <input type="color" id="bg-color" value="#2563eb"
                            class="w-full h-12 rounded-lg border border-gray-300 cursor-pointer" />
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <div class="pt-2 flex items-center justify-between">
                <button id="generateBtn" type="button" class="inline-flex items-center justify-center bg-gradient-to-r from-blue-500 to-indigo-600
         text-white font-semibold py-3 px-6 rounded-lg shadow transition transform
         hover:scale-[1.01] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-400
         disabled:opacity-60 disabled:cursor-not-allowed" disabled>
                    <svg id="spinner" class="hidden animate-spin -ml-1 mr-2 h-5 w-5" ...>...</svg>
                    <span>Generate QR</span>
                </button>

                <!-- Tip de descarga -->
                <p class="text-xs text-gray-500">El QR aparecerá abajo. Haz clic derecho para guardar.</p>
            </div>

            <!-- Resultado -->
            <div id="result" class="mt-4 text-center">
                <!-- Canvas/IMG del QR se inyecta aquí -->
            </div>

            <p id="form-help" class="sr-only">Formulario para generar un código QR con opciones de color y logotipo.</p>
        </form>
    </main>