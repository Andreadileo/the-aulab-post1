<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>The Aulab Post</title>

  {{-- Assets Vite: Bootstrap, CSS custom e JS --}}
  @vite([
    'resources/css/app.css',
    'resources/css/style.css',
    'resources/js/app.js',
    'resources/js/script.js'
  ])
</head>

<body class="bg-light">
  <x-navbar />

  <main class="container py-4">
    {{ $slot }}
  </main>

  <x-footer />
</body>
</html>
