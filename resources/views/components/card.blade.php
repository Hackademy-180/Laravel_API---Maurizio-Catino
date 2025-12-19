
<div class="card" >
    <div class="card-body d-flex flex-column justify-content-between">
        <div>
            <h5 class="card-title">{{$user["name"]}}</h5>
            <h6 class="card-subtitle mb-2">{{$user["username"]}}</h6>
        </div>
        
        <a class="custom_btn" href="{{route('user_detail', ["id" => $user['id']])}}" class="card-link">Dettaglio</a>
    </div>
</div>