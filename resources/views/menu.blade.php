@extends('layout')

@section('content')
    <h1>This is Menu Page</h1>

    <h3>Choose any menu as you like!</h3>

    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Exercitationem omnis similique eligendi animi suscipit
        error totam deserunt reiciendis commodi ipsum aspernatur sed ratione, hic est. Repudiandae officiis, consequatur
        officia, distinctio dolorum ex iure est natus quas aspernatur iusto dolores quasi! Itaque aliquid deleniti,
        laudantium amet doloremque molestias impedit deserunt cumque consequuntur minus perspiciatis velit vitae mollitia
        in, necessitatibus, doloribus harum ducimus neque adipisci? Dolorem nam beatae obcaecati fugit id suscipit autem
        maxime enim, voluptas fugiat necessitatibus? Voluptas, amet. Minima suscipit totam fugiat molestiae eos. Eligendi
        voluptatibus eos esse sapiente aspernatur maiores? Porro tempora adipisci facilis illo quam rerum sequi harum!
    </p>

    @foreach ($data as $key => $value)
        {{ $key . ' = ' . $value }}
        <br>
    @endforeach
@endsection
