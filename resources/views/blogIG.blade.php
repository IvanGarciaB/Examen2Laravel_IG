<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Blog IG</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f7f7fb; margin: 0; color: #1f2937; }
            header { background: #111827; color: #fff; padding: 24px; }
            .container { max-width: 980px; margin: 0 auto; padding: 24px; }
            .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
            .card { background: #fff; border-radius: 10px; padding: 16px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); }
            .post { margin-bottom: 18px; }
            .post h3 { margin: 0 0 8px; }
            .meta { color: #6b7280; font-size: 14px; }
            ul { padding-left: 18px; }
        </style>
    </head>
    <body>
        <header>
            <div class="container">
                <h1>Blog IG</h1>
                <p>Listado de publicaciones con sus comentarios y autores.</p>
            </div>
        </header>

        <div class="container">
            <section class="stats">
                <div class="card">
                    <strong>Info técnica</strong>
                    <ul>
                        <li>Migración: create_posts_table</li>
                        <li>Migración: create_comments_table</li>
                        <li>Controlador: BlogControllerIG</li>
                        <li>Tablas: users, posts, comments</li>
                    </ul>
                </div>
                <div class="card">
                    <strong>Tabla</strong>
                    <div>posts</div>
                    <div class="meta">Registros: {{ $postCount }}</div>
                </div>
                <div class="card">
                    <strong>Tabla</strong>
                    <div>comments</div>
                    <div class="meta">Registros: {{ $commentCount }}</div>
                </div>
                <div class="card">
                    <strong>Top usuarios</strong>
                    <ul>
                        @foreach ($topUsers as $user)
                            <li>{{ $user->name }} ({{ $user->posts_count }} posts)</li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section>
                @foreach ($posts as $post)
                    <article class="card post">
                        <h3>{{ $post->title }}</h3>
                        <div class="meta">Autor: {{ $post->user?->name ?? 'Sin autor' }} · Publicado: {{ optional($post->published_at)->format('Y-m-d') ?? 'N/A' }}</div>
                        <p>{{ $post->body }}</p>
                        <h4>Comentarios ({{ $post->comments->count() }})</h4>
                        <ul>
                            @foreach ($post->comments as $comment)
                                <li>
                                    <strong>{{ $comment->author_name }}</strong> ({{ $comment->author_email }}):
                                    {{ $comment->body }}
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </section>
        </div>
    </body>
</html>