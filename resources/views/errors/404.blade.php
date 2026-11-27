{{-- abort(404) inside a page (unknown piece or article): the same designed page as unknown URLs.
     Requests outside the site's middleware (e.g. /admin) have no $site yet, so it is shared here. --}}
@php
    $content = app(\App\Content\ContentRepository::class);
    if (! isset($site)) {
        $site = $content->settings(app()->getLocale());
        \Illuminate\Support\Facades\View::share('site', $site);
    }
@endphp
@include('pages.not-found', ['page' => $content->page('not_found', app()->getLocale())])
