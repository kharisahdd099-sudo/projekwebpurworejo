@php
    $perPage = request('per_page', 10);

    if ($perPage !== 'all') {
    $perPage = in_array((int) $perPage, [10, 20, 50, 100])
        ? (int) $perPage
        : 10;
}
@endphp

<div class="dataTables_length">
    <form method="GET" action="{{ url()->current() }}">
        @foreach(request()->except('per_page', 'page') as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach

        <select name="per_page" onchange="this.form.submit()">
            <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
            <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
            <option value="all" {{ $perPage == 'all' ? 'selected' : '' }}>Semua</option>
        </select>
    </form>
</div>
