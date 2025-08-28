@if ($isAdmin)
    <h2>You are an Admin</h2>
@elseif ($isGuest)
    <h2>You are a Guest</h2>
@else
    <h2>You are a Regular User</h2>
@endif