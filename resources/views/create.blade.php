

<x-layout>

    <form method="POST" action="{{ route('posts.store') }}">

        @CSRF

        <label for="uname">Username</label>
        <input id="uname" name="uname" type="text" size="50"> <br><br>
        <label for="title">Complain</label>
        <input id="title" name="title" type="text" size="50"> <br><br>
        <label for="text">Describe</label>
        <input id="text" name="text" type="text" size="50"><br><br>

        <button type="submit">Submit</button>

    </form>

</x-layout>

