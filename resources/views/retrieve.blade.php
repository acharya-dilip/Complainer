<x-layout>

    <div>

        <form method="post" action="{{route('posts.search')}}">
            @CSRF
            <label for="u_id">User ID:</label>
            <input id="u_id" name="u_id" type="number" size="50"> <br><br>

                <button type="submit">Submit</button>
        </form>

        @isset($posts)
            @if ($posts->isEmpty())
                <p>No Complained Registered from this username.</p>
            @else
                @foreach ($posts as $post)
                    <h1>Client: {{ $post->uname }}</h1>
                    <h1>Complaint: {{ $post->title }}</h1>
                    <h1>Description: {{ $post->text }}</h1>
                    <hr>
                    <form method="post" action="{{route('retrieve.post.solve',$post->u_id)}}">
                        @CSRF
                        <label for="solution">Solution:</label>
                        <input id="solution" name="solution" type="text" size="50">
                        <button type="submit">Submit</button>
                    </form>
                    <form method="POST" action="{{ route('retrieve.post.destroy', $post->u_id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit" style="color:red;">Delete</button>
                    </form>
                @endforeach
            @endif
        @endisset


    </div>


</x-layout>
