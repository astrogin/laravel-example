<ul class="profile-menu">
    @if(Auth::user()->isAdmin())
        <li>
            <a href="{{ route('admin.home') }}">Home</a>
        </li>
        <li>
            <a href="{{ route('admin.events') }}">Events</a>
        </li>
        <li>
            <a href="{{ route('admin.studios') }}">Studios</a>
        </li>
        <li>
            <a href="{{ route('admin.students') }}">Students</a>
        </li>
    @else
        <li>
            <a href="{{ route('user.home') }}">Home</a>
        </li>
        <li>
            <a href="{{ route('user.studio.edit') }}">Studio Profile</a>
        </li>
        <li>
            <a href="{{ route('user.students') }}">Students</a>
        </li>
        <li>
            <a href="{{ route('user.events') }}">Events</a>
        </li>
        <li>
            <a href="{{ route('user.performances') }}">Entries</a>
        </li>
        <li>
            <a href="{{ route('user.costs') }}">All Fees</a>
        </li>
        <li>
            <a href="{{ route('user.cart') }}">Cart</a>
        </li>
        <li>
            <a href="{{ route('user.payments') }}">Payments</a>
        </li>
    @endif
    <li>
        <button class="logout-button" form="logout-form">Logout</button>
        <form class="logout-form" id="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
        </form>
    </li>
</ul>