<x-layout>
    <main class="container">
        <section class="row justify-content-center">
            <article class="col-12 col-md-8 text-center my-5">
                <h1>Profilo utente</h1>
                <img id="user" src="/media/guest-user.webp" alt="">
                <p class="lead"><strong>Nome: </strong>{{$user['name']}} </p>
                <p class="lead"><strong>Username: </strong>{{$user['username']}} </p>
                <p class="lead"><strong>Email: </strong>{{$user['email']}} </p>
            </article>
        </section>
    </main>
</x-layout>