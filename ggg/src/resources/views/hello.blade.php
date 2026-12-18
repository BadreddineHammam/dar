<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog des Lauréats — Hello World (Laravel 13)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">
    <main class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8 space-y-6">
            <div class="border-b border-slate-100 pb-6">
                <span class="inline-flex items-center py-1 px-3 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Session 0 • Socle Technique Validé
                </span>
                <h1 class="mt-3 text-3xl font-bold text-slate-900">
                    Blog des Lauréats — Hello World
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Vérification de la pile PHP {{ $phpVersion }}, Laravel 13 et Tailwind CSS.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Runtime PHP</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">PHP {{ $phpVersion }}</p>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Framework</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">Laravel {{ $laravelVersion }}</p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>