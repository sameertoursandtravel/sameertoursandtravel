{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($static as $page)
    <url>
        <loc>{{ route($page['route']) }}</loc>
        <priority>{{ $page['priority'] }}</priority>
    </url>
@endforeach
@foreach ($vacancies as $v)
    <url>
        <loc>{{ route('vacancies.show', $v->slug) }}</loc>
        <lastmod>{{ $v->updated_at?->toDateString() }}</lastmod>
        <priority>0.8</priority>
    </url>
@endforeach
</urlset>
