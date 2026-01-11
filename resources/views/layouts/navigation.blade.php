<nav style="background:#fff; border-bottom:1px solid #ddd;">
    <div style="max-width:1200px; margin:auto; padding:12px 16px; display:flex; align-items:center; justify-content:space-between;">

        <!-- Title -->
        <h1 style="margin:0; font-size:20px; font-weight:bold;">
            My Comics Collection
        </h1>

        <!-- Menu -->
        <div>
            <a href="/finished" style="margin-right:12px; text-decoration:none; color:#333;">Finished</a>
            <a href="/ongoing" style="margin-right:12px; text-decoration:none; color:#333;">Ongoing</a>
            <a href="/wishlist" style="text-decoration:none; color:#333;">Wishlist</a>
        </div>

        <!-- Auth -->
        <div style="display:flex; align-items:center; gap:12px;">
            @auth
                <span style="font-size:14px;">{{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        style=" font-size: 10px; 
                        background: red;
                        border-radius: 3px; 
                        color:white; cursor:pointer; 
                        padding: 5px;">

                        Log-out

                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" style="text-decoration:none; color:#0066cc;">Login</a>
                <a href="{{ route('register') }}" style="text-decoration:none; color:#0066cc;">Register</a>
            @endguest
        </div>
    
    </div>
</nav>
