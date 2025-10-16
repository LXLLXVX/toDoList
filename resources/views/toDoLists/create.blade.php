@extends ('layout')

@section('content')
    <h1>Create a New List</h1>
    <form method="POST" action="{{ route('toDoList.store') }}">
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" class="form-control" id="title" placeholder="Enter a Title for the List">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <input type="text" name="description" class="form-control" id="description"
                placeholder="Enter a description for the task ">
        </div>

        <button type="submit" class="btn btn-primary">ADD</button>



    </form>
    <a href="{{ route(name: 'toDoList.index') }}">Back to the list</a>
@endsection
