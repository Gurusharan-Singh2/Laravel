<div>
    
    <h2>Profile</h2>
    {{-- <h2>{{ session('user', 'UserName') }}</h2> --}}
    <h2>Name is : {{ session('user')['UserName']}}</h2>
    <a href="logout">Logout</a>
</div>
