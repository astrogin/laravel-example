<div class="d-inline-block float-right">
    <div class="input-group mb-3">
        <form action="{{ $slot }}" id="search_form" method="get">
            @csrf
            <input type="text" class="form-control" placeholder="Search..." name="search">
            @foreach(Request()->all() as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
        </form>
        <div class="input-group-append">
            <button class="btn btn-outline-secondary" form="search_form">Search</button>
        </div>
    </div>
</div>