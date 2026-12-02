<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Access denied | Kopion</title>
    <style>
        body { margin: 0; padding: 2rem 1rem; background: #f5f1ea; color: #2c241e; font: 1rem/1.5 system-ui, sans-serif; }
        main { max-width: 36rem; margin: 8vh auto; padding: 2rem; background: white; border: 1px solid #e0d6cc; border-top: 4px solid #6f4e37; border-radius: 1rem; }
        nav { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 1.5rem; }
        a { padding: .6rem 1rem; border-radius: .5rem; background: #6f4e37; color: white; }
    </style>
</head>
<body>
    <main>
        <p>Kopion &amp; La Capital del Caf?</p>
        <h1>403 ? Access denied</h1>
        <p>{{ $exception->getMessage() ?: 'Your role does not have permission to perform this action.' }}</p>
        <nav aria-label="Return to Kopion">
            @if (auth()->user()?->is_active && auth()->user()->hasAnyRole(\App\Models\Role::STAFF))
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @endif
            <a href="{{ route('home') }}">Home</a>
        </nav>
    </main>
</body>
</html>
