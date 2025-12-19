<x-layout>
    <x-header title="Chi siamo"/>
    <main class="container my-5">
        <section class="row">
            @foreach ($users as $user)
            <article class="col-12 col-md-2 mb-3">
                <x-card :user="$user"/>
            </article>
            @endforeach
        </section>
    </main>
</x-layout>