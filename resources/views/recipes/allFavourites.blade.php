@extends('layout.app')

@section('content')
<style>
    h2{
        text-align: center;
        color: white;
        margin: 20px;
    }
    .my_fav{
        display: flex;
        justify-content: center;
        flex-direction: row;
        flex-wrap: wrap;
        gap: 20px;
        border-radius: 10px;
        background: rgb(34, 37, 100);
        color: white ;
    }
</style>
<div class="home">
        <h2>All Favourtites</h2>

    @foreach($users as $user)
        <div class="card my-3 p-3">
            <h4><i class="fa-solid fa-user"></i> {{ $user->name }}</h4>
            <ul class="my_fav">
                @forelse($user->favourites as $fav)
                    <li>
                        {{ $fav->recipe->name ?? 'Deleted Recipe' }}
                    </li>
                @empty
                    <li>No favourites yet.</li>
                @endforelse
            </ul>
        </div>
    @endforeach
@endsection
</div>
